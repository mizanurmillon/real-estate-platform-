<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\CMS\Banner\BannerController;
use App\Http\Controllers\Web\Backend\CMS\Blog\BlogBannerController;
use App\Http\Controllers\Web\Backend\CMS\Home\HomeBannerController;
use App\Http\Controllers\Web\Backend\CMS\Home\HomeChooseController;
use App\Http\Controllers\Web\Backend\CMS\Join\JoinBannerController;
use App\Http\Controllers\Web\Backend\CMS\Team\TeamBannerController;
use App\Http\Controllers\Web\Backend\CMS\About\AboutBannerController;
use App\Http\Controllers\Web\Backend\CMS\Overview\OverviewController;
use App\Http\Controllers\Web\Backend\CMS\Buying\BuyingBannerController;
use App\Http\Controllers\Web\Backend\CMS\Contact\ContactBannerController;
use App\Http\Controllers\Web\Backend\CMS\Selling\SellingBannerController;
use App\Http\Controllers\Web\Backend\CMS\MoreGives\MoreGivesBannerController;
use App\Http\Controllers\Web\Backend\CMS\OurOffice\OurOfficeBannerController;
use App\Http\Controllers\Web\Backend\CMS\MoreGives\MoreGivesPurposeController;
use App\Http\Controllers\Web\Backend\CMS\Commercial\CommercialBannerController;
use App\Http\Controllers\Web\Backend\CMS\UnitedRealState\UnitedRealStateBannerController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

//FAQ Routes
Route::controller(FaqController::class)->group(function () {
    Route::get('/faqs', 'index')->name('admin.faqs.index');
    Route::get('/faqs/create', 'create')->name('admin.faqs.create');
    Route::post('/faqs/store', 'store')->name('admin.faqs.store');
    Route::get('/faqs/edit/{id}', 'edit')->name('admin.faqs.edit');
    Route::post('/faqs/update/{id}', 'update')->name('admin.faqs.update');
    Route::post('/faqs/status/{id}', 'status')->name('admin.faqs.status');
    Route::post('/faqs/destroy/{id}', 'destroy')->name('admin.faqs.destroy');
});

Route::prefix('cms')->name('admin.cms.')->group(function () {

    Route::controller( BannerController::class)->prefix('banner/')->name('banner.')->group(function () {
        Route::get('/','index')->name('index');
        Route::get("/edit/{id}","edit")->name("edit");
         Route::post('/update/{id}','update')->name('update');
    });

    Route::controller(HomeChooseController::class)->prefix('home/choose')->name('home.choose.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
    });
    
    Route::controller(OverviewController::class)->prefix('overview/')->name('overview.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
    });

});