<?php

namespace App\Http\Controllers;

use App\Models\ImportBatch;
use App\Services\CampaignDataImporter;
use App\Services\SpreadsheetReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Bulk entry: the same fields as the manual form, arriving as a CSV/Excel file.
 * Upload is a dry run — nothing is written until the preview is confirmed.
 */
class ImportController extends Controller
{
    public function __construct(private CampaignDataImporter $importer) {}

    public function index()
    {
        $batches = ImportBatch::with(['user', 'agency'])
            ->when($this->lockedAgencyId(), fn ($q, $agencyId) => $q->where('agency_id', $agencyId))
            ->latest()
            ->paginate(15);

        return view('imports.index', [
            'batches' => $batches,
            'campaignColumns' => CampaignDataImporter::templateColumns(ImportBatch::TYPE_CAMPAIGN_DATA),
            'socialColumns' => CampaignDataImporter::templateColumns(ImportBatch::TYPE_SOCIAL_ACCOUNTS),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:20480'],
            'type' => ['required', 'in:'.ImportBatch::TYPE_CAMPAIGN_DATA.','.ImportBatch::TYPE_SOCIAL_ACCOUNTS],
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, SpreadsheetReader::SUPPORTED_EXTENSIONS, true)) {
            return back()->withErrors([
                'file' => 'Upload a .csv, .xlsx or .xls file (got .'.$extension.').',
            ]);
        }

        $path = $file->store('imports');

        try {
            $preview = $this->importer->preview(
                Storage::path($path),
                $extension,
                $request->type,
                $this->lockedAgencyName(),
            );
        } catch (\Throwable $e) {
            Storage::delete($path);

            return back()->withErrors(['file' => 'Could not read that file: '.$e->getMessage()]);
        }

        $batch = ImportBatch::create([
            'user_id' => Auth::id(),
            'agency_id' => Auth::user()->agency_id,
            'type' => $request->type,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'status' => 'previewed',
            'row_count' => $preview['row_count'],
            'valid_row_count' => $preview['row_count'] - $preview['error_count'],
            'error_count' => $preview['error_count'],
            'summary' => [
                'stats' => $preview['stats'],
                'missing_columns' => $preview['missing_columns'],
                'unmapped_headers' => $preview['unmapped_headers'],
                'warning_count' => $preview['warning_count'],
            ],
        ]);

        return redirect()->route('imports.show', $batch);
    }

    public function show(ImportBatch $batch)
    {
        $this->authoriseBatch($batch);

        return view('imports.show', [
            'batch' => $batch,
            'preview' => $this->preview($batch),
        ]);
    }

    public function confirm(ImportBatch $batch)
    {
        $this->authoriseBatch($batch);

        abort_if($batch->status === 'committed', 409, 'This file has already been imported.');

        $preview = $this->preview($batch);

        if ($preview['missing_columns']) {
            return back()->withErrors([
                'file' => 'Missing required columns: '.implode(', ', $preview['missing_columns']).'.',
            ]);
        }

        $written = $this->importer->commit($preview);

        $batch->update([
            'status' => 'committed',
            'committed_at' => now(),
            'summary' => array_merge($batch->summary ?? [], ['written' => $written]),
        ]);

        $message = $batch->type === ImportBatch::TYPE_SOCIAL_ACCOUNTS
            ? "Imported {$written['accounts']} social accounts."
            : "Imported {$written['engagements']} engagements and {$written['deliverables']} content pieces.";

        if ($batch->error_count > 0) {
            $message .= " {$batch->error_count} row(s) were skipped — see the report below.";
        }

        return redirect()->route('imports.show', $batch)->with('success', $message);
    }

    public function destroy(ImportBatch $batch)
    {
        $this->authoriseBatch($batch);

        Storage::delete($batch->path);
        $batch->delete();

        return redirect()->route('imports.index')->with('success', 'Upload discarded.');
    }

    /**
     * Blank template with the exact columns the importer understands.
     */
    public function template(string $type, string $format): StreamedResponse
    {
        abort_unless(in_array($type, [ImportBatch::TYPE_CAMPAIGN_DATA, ImportBatch::TYPE_SOCIAL_ACCOUNTS], true), 404);
        abort_unless(in_array($format, ['csv', 'xlsx'], true), 404);

        $columns = CampaignDataImporter::templateColumns($type);
        $example = $this->exampleRow($type);
        $filename = str_replace('_', '-', $type).'-template.'.$format;

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($columns, $example) {
                $out = fopen('php://output', 'w');
                fputcsv($out, $columns);
                fputcsv($out, $example);
                fclose($out);
            }, $filename, ['Content-Type' => 'text/csv']);
        }

        return response()->streamDownload(function () use ($columns, $example) {
            $spreadsheet = new Spreadsheet;
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Template');
            $sheet->fromArray([$columns, $example], null, 'A1');
            $sheet->getStyle('A1:'.$sheet->getHighestColumn().'1')->getFont()->setBold(true);

            foreach (range('A', $sheet->getHighestColumn()) as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /**
     * @return list<string>
     */
    private function exampleRow(string $type): array
    {
        return $type === ImportBatch::TYPE_SOCIAL_ACCOUNTS
            ? ['Protity', 'instagram', '@pr0tity', 'https://www.instagram.com/pr0tity/', '250000', '3.4']
            : [
                'BnW', 'Vaseline', 'Stackmist', 'Gluta Hya IM', 'Protity',
                '66667', "1 Event Reel\n1 Product Review Content",
                'Content 1', 'Event Reel', 'March', '2025', 'published',
                '', '2025-03-12', 'facebook', 'https://www.facebook.com/reel/1675568716500384',
                '3283', '', '59', '4', '2', '',
            ];
    }

    /**
     * @return array<string, mixed>
     */
    private function preview(ImportBatch $batch): array
    {
        return $this->importer->preview(
            Storage::path($batch->path),
            pathinfo($batch->original_name, PATHINFO_EXTENSION),
            $batch->type,
            $this->lockedAgencyName(),
        );
    }

    private function authoriseBatch(ImportBatch $batch): void
    {
        $user = Auth::user();

        abort_unless($user->isAdmin() || $batch->user_id === $user->id, 403);
        abort_unless(Storage::exists($batch->path), 410, 'The uploaded file is no longer available.');
    }

    private function lockedAgencyId(): ?int
    {
        $user = Auth::user();

        return $user->isAgency() ? $user->agency_id : null;
    }

    private function lockedAgencyName(): ?string
    {
        $user = Auth::user();

        return $user->isAgency() ? $user->agency?->name : null;
    }
}
