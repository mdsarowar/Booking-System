<?php

namespace Modules\Visa\Routes;

use Illuminate\Support\Facades\Route;
use Modules\Visa\Pages\VisaPage;
use Modules\Visa\Pages\DetailPage;
use Modules\Visa\Pages\ApplicationsForm;
use Modules\Visa\Pages\User\VisaBookingDetailPage;




// Visa
Route::group(['prefix' => config('visa.visa_route_prefix')], function () {
    Route::get('/', VisaPage::class)->name('visa.search');
    Route::get('/{slug}', DetailPage::class)->name('visa.detail');
    Route::get('/{slug}/applications/{code}', ApplicationsForm::class)->name('visa.applications');
});

//  Related to user
Route::group([
    'prefix' => 'user/' . config('visa.visa_route_prefix'),
    'middleware' => ['auth'],
], function () {
    Route::get('/booking/{code}', VisaBookingDetailPage::class)->name('visa.user.booking-detail');
});
