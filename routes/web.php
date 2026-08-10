<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\InfluencerController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\InfluencerRateController;
use App\Http\Controllers\DeliverableController;
use App\Http\Controllers\SocialAccountController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ImportController;







// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Dashboard Route
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Master data — admins only; agency users introduce these names through their submissions.
Route::middleware('admin')->group(function () {
    // Business Units Routes
    Route::resource('business-units', BusinessUnitController::class);

    // Brands Routes
    Route::resource('brands', BrandController::class);

    // Agencies Routes
    Route::resource('agencies', AgencyController::class);
});

// Campaign data submission (full engagement + content pieces + metrics in one form)
Route::get('submissions/create', [SubmissionController::class, 'create'])->name('submissions.create');
Route::post('submissions', [SubmissionController::class, 'store'])->name('submissions.store');
Route::get('submissions/{influencerRate}/edit', [SubmissionController::class, 'edit'])->name('submissions.edit');
Route::put('submissions/{influencerRate}', [SubmissionController::class, 'update'])->name('submissions.update');

// Same fields, uploaded in bulk as Excel/CSV
Route::get('imports', [ImportController::class, 'index'])->name('imports.index');
Route::post('imports', [ImportController::class, 'store'])->name('imports.store');
Route::get('imports/template/{type}/{format}', [ImportController::class, 'template'])->name('imports.template');
Route::get('imports/{batch}', [ImportController::class, 'show'])->name('imports.show');
Route::post('imports/{batch}/confirm', [ImportController::class, 'confirm'])->name('imports.confirm');
Route::delete('imports/{batch}', [ImportController::class, 'destroy'])->name('imports.destroy');


// Influencers Routes
Route::resource('influencers', InfluencerController::class);
Route::get('influencers/{influencer}/rates', [InfluencerController::class, 'rates'])->name('influencers.rates');

// Campaigns Routes
Route::resource('campaigns', CampaignController::class);
Route::get('campaigns/{campaign}/influencers', [CampaignController::class, 'influencers'])->name('campaigns.influencers');

// Influencer Rates Routes
Route::resource('influencer-rates', InfluencerRateController::class);

// Deliverables (content pieces + performance metrics under an engagement)
Route::post('influencer-rates/{influencerRate}/deliverables', [DeliverableController::class, 'store'])->name('deliverables.store');
Route::put('deliverables/{deliverable}', [DeliverableController::class, 'update'])->name('deliverables.update');
Route::delete('deliverables/{deliverable}', [DeliverableController::class, 'destroy'])->name('deliverables.destroy');

// Social accounts (per influencer)
Route::post('influencers/{influencer}/social-accounts', [SocialAccountController::class, 'store'])->name('social-accounts.store');
Route::delete('social-accounts/{socialAccount}', [SocialAccountController::class, 'destroy'])->name('social-accounts.destroy');

// Filtering Routes
Route::get('influencer-rates/filter/business-unit/{businessUnit}', [InfluencerRateController::class, 'filterByBusinessUnit'])->name('influencer-rates.filter.business-unit');
Route::get('influencer-rates/filter/brand/{brand}', [InfluencerRateController::class, 'filterByBrand'])->name('influencer-rates.filter.brand');
Route::get('influencer-rates/filter/agency/{agency}', [InfluencerRateController::class, 'filterByAgency'])->name('influencer-rates.filter.agency');
Route::get('influencer-rates/filter/influencer/{influencer}', [InfluencerRateController::class, 'filterByInfluencer'])->name('influencer-rates.filter.influencer');
Route::get('influencer-rates/filter/campaign/{campaign}', [InfluencerRateController::class, 'filterByCampaign'])->name('influencer-rates.filter.campaign');

// Ajax Routes for Dynamic Dropdowns
Route::get('api/brands-by-business-unit/{businessUnit}', [InfluencerRateController::class, 'getBrandsByBusinessUnit']);
Route::get('api/agencies-by-brand/{brand}', [InfluencerRateController::class, 'getAgenciesByBrand']);

});




































require __DIR__.'/auth.php';
