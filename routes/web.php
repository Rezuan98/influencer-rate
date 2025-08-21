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







// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Dashboard Route
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Business Units Routes
Route::resource('business-units', BusinessUnitController::class);


// Brands Routes
Route::resource('brands', BrandController::class);


// Agencies Routes
Route::resource('agencies', AgencyController::class);


// Influencers Routes
Route::resource('influencers', InfluencerController::class);
Route::get('influencers/{influencer}/rates', [InfluencerController::class, 'rates'])->name('influencers.rates');

// Campaigns Routes
Route::resource('campaigns', CampaignController::class);
Route::get('campaigns/{campaign}/influencers', [CampaignController::class, 'influencers'])->name('campaigns.influencers');

// Influencer Rates Routes
Route::resource('influencer-rates', InfluencerRateController::class);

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
