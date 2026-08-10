<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\BusinessUnit;
use App\Models\Campaign;
use App\Models\Deliverable;
use App\Models\ImportBatch;
use App\Models\Influencer;
use App\Models\InfluencerRate;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class CampaignDataEntryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function agencyUser(Agency $agency): User
    {
        return User::factory()->create(['role' => User::ROLE_AGENCY, 'agency_id' => $agency->id]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'business_unit' => 'BnW',
            'brand' => 'Vaseline',
            'agency' => 'Stackmist',
            'campaign' => 'Gluta Hya IM',
            'influencer' => 'Protity',
            'total_amount' => '66667',
            'content_overview' => "1 Event Reel\n1 Product Review Content",
            'deliverables' => [
                [
                    'title' => 'Content 1',
                    'type' => 'Event Reel',
                    'platform' => 'facebook',
                    'status' => 'published',
                    'published_at' => '2025-03-12',
                    'content_url' => 'https://www.facebook.com/reel/1675568716500384',
                    'views' => '3283',
                    'likes' => '59',
                    'comments' => '4',
                    'shares' => '2',
                ],
                [
                    'title' => 'Content 2',
                    'type' => 'Product Review',
                    'platform' => 'instagram',
                    'status' => 'pending',
                ],
            ],
            'social_accounts' => [
                ['platform' => 'instagram', 'handle' => '@pr0tity', 'followers' => '250000', 'engagement_rate' => '3.4'],
            ],
        ], $overrides);
    }

    public function test_data_entry_pages_render(): void
    {
        $admin = $this->admin();
        Influencer::create(['name' => 'Protity']);

        $this->actingAs($admin)->get(route('submissions.create'))
            ->assertOk()
            ->assertSee('Content Pieces')
            ->assertSee('Social Accounts');

        // Prefill from an influencer/campaign page carries through.
        $this->actingAs($admin)
            ->get(route('submissions.create', ['influencer' => Influencer::first()->id]))
            ->assertOk()
            ->assertSee('value="Protity"', false);

        $this->actingAs($admin)->get(route('imports.index'))
            ->assertOk()
            ->assertSee('Upload a file');
    }

    public function test_manual_submission_creates_every_displayed_field(): void
    {
        $response = $this->actingAs($this->admin())
            ->post(route('submissions.store'), $this->payload());

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $rate = InfluencerRate::first();

        $this->assertNotNull($rate);
        $this->assertEquals('66667.00', $rate->total_amount);
        $this->assertEquals('BnW', $rate->businessUnit->name);
        $this->assertEquals('Vaseline', $rate->brand->name);
        $this->assertEquals('Stackmist', $rate->agency->name);
        $this->assertEquals('Gluta Hya IM', $rate->campaign->name);
        $this->assertEquals('Protity', $rate->influencer->name);

        $this->assertCount(2, $rate->deliverables);

        $published = $rate->deliverables->firstWhere('title', 'Content 1');
        $this->assertSame('facebook', $published->platform);
        $this->assertSame(3283, $published->views);
        $this->assertSame(65, $published->engagement);

        $this->assertDatabaseHas('social_accounts', [
            'influencer_id' => $rate->influencer_id,
            'platform' => 'instagram',
            'handle' => '@pr0tity',
            'followers' => 250000,
        ]);

        // Brand/BU and brand/agency links used by the filters are wired up too.
        $this->assertTrue($rate->businessUnit->brands->contains($rate->brand));
        $this->assertTrue($rate->brand->agencies->contains($rate->agency));
    }

    public function test_editing_a_submission_removes_dropped_content_pieces(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('submissions.store'), $this->payload());

        $rate = InfluencerRate::first();
        $keep = $rate->deliverables->firstWhere('title', 'Content 1');

        $this->actingAs($admin)->put(route('submissions.update', $rate), $this->payload([
            'total_amount' => '70000',
            'deliverables' => [
                [
                    'id' => $keep->id,
                    'title' => 'Content 1',
                    'type' => 'Event Reel',
                    'platform' => 'facebook',
                    'status' => 'published',
                    'views' => '9999',
                ],
            ],
        ]))->assertSessionHasNoErrors();

        $this->assertEquals('70000.00', $rate->fresh()->total_amount);
        $this->assertCount(1, $rate->fresh()->deliverables);
        $this->assertSame(9999, $keep->fresh()->views);
    }

    public function test_blank_repeatable_rows_are_ignored(): void
    {
        $this->actingAs($this->admin())
            ->post(route('submissions.store'), $this->payload([
                'deliverables' => [
                    ['title' => '', 'type' => 'Reel', 'status' => 'pending', 'views' => ''],
                ],
                'social_accounts' => [
                    ['platform' => 'facebook', 'handle' => '', 'url' => ''],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame(0, Deliverable::count());
        $this->assertSame(0, SocialAccount::count());
    }

    public function test_csv_import_previews_then_commits(): void
    {
        $csv = <<<'CSV'
        BU,Brand,Agency,Campaign,Influencer,Rate,Content Overview,Content,Content Type,Month,Year,Platform,Link,Views,Likes,Comments,Shares
        BnW,Vaseline,Stackmist,Gluta Hya IM,Protity,"66,667",1 Event Reel,Content 1,Event Reel,March,2025,Facebook,https://facebook.com/reel/1,3283,59,4,2
        BnW,Vaseline,Stackmist,Gluta Hya IM,Protity,"66,667",1 Event Reel,Content 1,Event Reel,March,2025,Instagram,https://instagram.com/reel/1,57334,1312,12,42
        BnW,Dove,Stackmist,Winter Care,Afsara,"55,556",1 Review,Content 1,Product Review,April,2025,TikTok,https://tiktok.com/@a/video/1,21200,778,5,
        CSV;

        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('imports.store'), [
                'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
                'file' => UploadedFile::fake()->createWithContent('campaigns.csv', $csv),
            ])
            ->assertRedirect();

        $batch = ImportBatch::first();

        $this->assertSame(3, $batch->row_count);
        $this->assertSame(0, $batch->error_count);
        $this->assertSame('previewed', $batch->status);

        // Preview is a dry run: still nothing in the database.
        $this->assertSame(0, InfluencerRate::count());

        $this->actingAs($admin)->get(route('imports.show', $batch))
            ->assertOk()
            ->assertSee('Gluta Hya IM');

        $this->actingAs($admin)->post(route('imports.confirm', $batch))->assertRedirect();

        $this->assertSame('committed', $batch->fresh()->status);
        $this->assertSame(2, InfluencerRate::count());
        $this->assertSame(3, Deliverable::count());

        $rate = InfluencerRate::whereHas('influencer', fn ($q) => $q->where('name', 'Protity'))->first();
        $this->assertEquals('66667.00', $rate->total_amount);
        $this->assertCount(2, $rate->deliverables);

        $facebook = $rate->deliverables->firstWhere('platform', 'facebook');
        $this->assertSame('Content 1 — Facebook', $facebook->title);
        $this->assertSame(3283, $facebook->views);
        $this->assertSame('published', $facebook->status);
        $this->assertSame('2025-03-01', $facebook->published_at->toDateString());
    }

    public function test_reimporting_the_same_file_updates_instead_of_duplicating(): void
    {
        $csv = "business_unit,brand,agency,campaign,influencer,rate,content_no,platform,views\n"
             ."BnW,Vaseline,Stackmist,Gluta Hya IM,Protity,66667,Content 1,facebook,100\n";

        $admin = $this->admin();

        foreach ([100, 500] as $views) {
            $this->actingAs($admin)->post(route('imports.store'), [
                'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
                'file' => UploadedFile::fake()->createWithContent(
                    'campaigns.csv',
                    str_replace('facebook,100', 'facebook,'.$views, $csv)
                ),
            ]);

            $this->actingAs($admin)->post(route('imports.confirm', ImportBatch::latest('id')->first()));
        }

        $this->assertSame(1, InfluencerRate::count());
        $this->assertSame(1, Deliverable::count());
        $this->assertSame(500, Deliverable::first()->views);
    }

    public function test_rows_missing_required_fields_are_skipped(): void
    {
        // Row 2 has no business unit and no earlier row to inherit one from.
        $csv = "business_unit,brand,agency,campaign,influencer,rate,platform,url,views\n"
             .",Vaseline,Stackmist,Gluta Hya IM,Nobody,66667,facebook,https://facebook.com/reel/2,10\n"
             ."BnW,Vaseline,Stackmist,Gluta Hya IM,Protity,66667,facebook,https://facebook.com/reel/1,3283\n";

        $admin = $this->admin();

        $this->actingAs($admin)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'file' => UploadedFile::fake()->createWithContent('campaigns.csv', $csv),
        ]);

        $batch = ImportBatch::first();
        $this->assertSame(1, $batch->error_count);
        $this->assertSame(1, $batch->valid_row_count);

        $this->actingAs($admin)->post(route('imports.confirm', $batch));

        $this->assertSame(1, InfluencerRate::count());
        $this->assertDatabaseMissing('influencers', ['name' => 'Nobody']);
    }

    public function test_unusable_values_are_dropped_but_the_row_still_imports(): void
    {
        $csv = "business_unit,brand,agency,campaign,influencer,rate,platform,url,views,likes\n"
             ."BnW,Vaseline,Stackmist,Gluta Hya IM,Rakib,66667,snapchat,not-a-url,many,42\n";

        $admin = $this->admin();

        $this->actingAs($admin)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'file' => UploadedFile::fake()->createWithContent('campaigns.csv', $csv),
        ]);

        $batch = ImportBatch::first();
        $this->assertSame(0, $batch->error_count);
        $this->assertSame(1, $batch->summary['warning_count']); // one row, adjusted

        $this->actingAs($admin)->get(route('imports.show', $batch))
            ->assertOk()
            ->assertSee('import with adjustments');

        $this->actingAs($admin)->post(route('imports.confirm', $batch));

        $deliverable = Deliverable::first();
        $this->assertSame(1, InfluencerRate::count());
        $this->assertNull($deliverable->platform);
        $this->assertNull($deliverable->content_url);
        $this->assertNull($deliverable->views);
        $this->assertSame(42, $deliverable->likes);
    }

    public function test_wide_layout_with_per_platform_columns_and_merged_cells(): void
    {
        // Shape of the real agency export: identity cells only on the first row of a
        // block, one column group per platform.
        $csv = 'BU,Brand,Agency,Campaign,Influencer Name,Content Quantity,Influencer Rate,Content No,Publication Month,Content Type,'
             .'FB Content Link,FB Views,FB Reach,FB Likes,FB Comments,FB Shares,Total Eng,'
             ."IG Content Link,IG Views,IG Likes,IG Comments,IG Shares,Total Eng\n"
             .'BnW,Vaseline,Stackmist,Gluta Hya IM,Protity,2 Reels,66667,Content 1,March,Event Reel,'
             .'https://facebook.com/reel/1,3283,n/a,59,4,2,65,'
             ."https://instagram.com/reel/1,57334,1312,12,42,1366\n"
             .',,,,,,,Content 2,April,Product Review,'
             .'https://facebook.com/reel/2,13358,n/a,81,0,0,81,'
             .",,,,,\n";

        $admin = $this->admin();

        $this->actingAs($admin)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'file' => UploadedFile::fake()->createWithContent('wide.csv', $csv),
        ]);

        $batch = ImportBatch::first();
        $this->assertSame(2, $batch->row_count);
        $this->assertSame(0, $batch->error_count);

        $this->actingAs($admin)->post(route('imports.confirm', $batch));

        // Two rows of the same influencer collapse into one engagement...
        $this->assertSame(1, InfluencerRate::count());

        $rate = InfluencerRate::first();
        $this->assertEquals('66667.00', $rate->total_amount);
        $this->assertSame('2 Reels', $rate->content_overview);

        // ...and each platform column block becomes its own content piece.
        $this->assertSame(3, $rate->deliverables()->count());

        $facebook = $rate->deliverables->firstWhere('title', 'Content 1 — Facebook');
        $this->assertSame(3283, $facebook->views);
        $this->assertNull($facebook->reach); // "n/a" is not a number
        $this->assertSame('https://facebook.com/reel/1', $facebook->content_url);

        $instagram = $rate->deliverables->firstWhere('title', 'Content 1 — Instagram');
        $this->assertSame(57334, $instagram->views);

        $second = $rate->deliverables->firstWhere('title', 'Content 2 — Facebook');
        $this->assertSame('Product Review', $second->type);
        $this->assertSame('Publication: April', $second->notes);
    }

    public function test_xlsx_import_reads_the_first_sheet(): void
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray([
            ['Business Unit', 'Brand', 'Agency', 'Campaign', 'Influencer', 'Total Amount', 'Content', 'Platform', 'Views'],
            ['BnW', 'Vaseline', 'Stackmist', 'Gluta Hya IM', 'Protity', 66667, 'Content 1', 'Instagram', 57334],
        ], null, 'A1');

        $path = tempnam(sys_get_temp_dir(), 'xlsx').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        $admin = $this->admin();

        $this->actingAs($admin)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'file' => new UploadedFile($path, 'campaigns.xlsx', null, null, true),
        ])->assertRedirect();

        $batch = ImportBatch::first();
        $this->assertSame(1, $batch->row_count);
        $this->assertSame(0, $batch->error_count);

        $this->actingAs($admin)->post(route('imports.confirm', $batch));

        $this->assertSame(1, InfluencerRate::count());
        $this->assertSame(57334, Deliverable::first()->views);

        @unlink($path);
    }

    public function test_social_account_import(): void
    {
        $csv = "influencer,platform,handle,url,followers,engagement rate\n"
             ."Protity,instagram,@pr0tity,https://instagram.com/pr0tity,250K,3.4%\n";

        $admin = $this->admin();

        $this->actingAs($admin)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_SOCIAL_ACCOUNTS,
            'file' => UploadedFile::fake()->createWithContent('accounts.csv', $csv),
        ]);

        $this->actingAs($admin)->post(route('imports.confirm', ImportBatch::first()));

        $this->assertDatabaseHas('social_accounts', [
            'platform' => 'instagram',
            'handle' => '@pr0tity',
            'followers' => 250000,
        ]);
        $this->assertEquals('3.40', SocialAccount::first()->engagement_rate);
    }

    public function test_agency_users_only_see_and_submit_their_own_data(): void
    {
        $mine = Agency::create(['name' => 'Stackmist']);
        $theirs = Agency::create(['name' => 'Rival Agency']);

        $seed = fn (Agency $agency, string $influencer) => InfluencerRate::create([
            'business_unit_id' => BusinessUnit::create(['name' => 'BnW '.$agency->id])->id,
            'brand_id' => Brand::create(['name' => 'Brand '.$agency->id])->id,
            'agency_id' => $agency->id,
            'influencer_id' => Influencer::create(['name' => $influencer])->id,
            'campaign_id' => Campaign::create(['name' => 'Campaign '.$agency->id])->id,
            'total_amount' => 1000,
            'content_overview' => 'x',
        ]);

        $ours = $seed($mine, 'Protity');
        $foreign = $seed($theirs, 'Someone Else');

        $user = $this->agencyUser($mine);

        $this->actingAs($user)->get(route('influencer-rates.index'))
            ->assertOk()
            ->assertSee('Protity')
            ->assertDontSee('Someone Else');

        // Another agency's engagement is not reachable at all.
        $this->actingAs($user)->get(route('influencer-rates.show', $foreign))->assertNotFound();
        $this->actingAs($user)->get(route('submissions.edit', $foreign))->assertNotFound();
        $this->actingAs($user)->get(route('submissions.edit', $ours))->assertOk();

        // Master data stays with admins.
        $this->actingAs($user)->get(route('agencies.index'))->assertForbidden();
    }

    public function test_agency_submissions_are_forced_onto_their_own_agency(): void
    {
        $mine = Agency::create(['name' => 'Stackmist']);
        $user = $this->agencyUser($mine);

        $this->actingAs($user)
            ->post(route('submissions.store'), $this->payload(['agency' => 'Rival Agency']))
            ->assertSessionHasNoErrors();

        $rate = InfluencerRate::withoutGlobalScopes()->first();

        $this->assertSame($mine->id, $rate->agency_id);
        $this->assertDatabaseMissing('agencies', ['name' => 'Rival Agency']);
    }

    public function test_agency_import_rejects_rows_belonging_to_another_agency(): void
    {
        $mine = Agency::create(['name' => 'Stackmist']);
        $user = $this->agencyUser($mine);

        $csv = "business_unit,brand,agency,campaign,influencer,rate\n"
             ."BnW,Vaseline,Stackmist,Gluta Hya IM,Protity,66667\n"
             ."BnW,Vaseline,Rival Agency,Gluta Hya IM,Someone Else,66667\n";

        $this->actingAs($user)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'file' => UploadedFile::fake()->createWithContent('campaigns.csv', $csv),
        ]);

        $batch = ImportBatch::first();
        $this->assertSame(1, $batch->error_count);

        $this->actingAs($user)->post(route('imports.confirm', $batch));

        $this->assertSame(1, InfluencerRate::withoutGlobalScopes()->count());
        $this->assertDatabaseMissing('influencers', ['name' => 'Someone Else']);
    }

    public function test_another_users_upload_is_not_readable(): void
    {
        $agency = Agency::create(['name' => 'Stackmist']);
        $owner = $this->agencyUser($agency);
        $other = $this->agencyUser($agency);

        $this->actingAs($owner)->post(route('imports.store'), [
            'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
            'file' => UploadedFile::fake()->createWithContent('campaigns.csv', "business_unit,brand,agency,campaign,influencer\nBnW,Vaseline,Stackmist,C,I\n"),
        ]);

        $this->actingAs($other)->get(route('imports.show', ImportBatch::first()))->assertForbidden();
    }

    public function test_templates_download(): void
    {
        $admin = $this->admin();

        $csv = $this->actingAs($admin)->get(route('imports.template', ['type' => 'campaign_data', 'format' => 'csv']));
        $csv->assertOk();
        $this->assertStringContainsString('business_unit', $csv->streamedContent());

        $this->actingAs($admin)
            ->get(route('imports.template', ['type' => 'social_accounts', 'format' => 'xlsx']))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_unsupported_file_types_are_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post(route('imports.store'), [
                'type' => ImportBatch::TYPE_CAMPAIGN_DATA,
                'file' => UploadedFile::fake()->create('notes.pdf', 10),
            ])
            ->assertSessionHasErrors('file');

        $this->assertSame(0, ImportBatch::count());
    }
}
