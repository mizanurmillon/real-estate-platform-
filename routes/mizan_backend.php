<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\BlogController;
use App\Http\Controllers\Web\Backend\CityController;
use App\Http\Controllers\Web\Backend\CountryController;
use App\Http\Controllers\Web\Backend\OurTeamController;
use App\Http\Controllers\Web\Backend\NewsletterController;
use App\Http\Controllers\Web\Backend\OurOfficesController;
use App\Http\Controllers\Web\Backend\OurServicesController;


Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', 'index')->name('admin.blogs.index');
    Route::get('/blog/create', 'create')->name('admin.blogs.create');
    Route::post('/blog/store', 'store')->name('admin.blogs.store');
    Route::get('/blog/{id}/edit', 'edit')->name('admin.blogs.edit');
    Route::post('/blog/{id}/update', 'update')->name('admin.blogs.update');
    Route::delete('/blog/{id}/destroy', 'destroy')->name('admin.blogs.destroy');
    Route::post('/blog/{id}/status', 'status')->name('admin.blogs.status');
});

Route::controller(OurServicesController::class)->group(function () {
    Route::get('/our-services', 'index')->name('admin.our_services.index');
    Route::get('/our-services/create', 'create')->name('admin.our_services.create');
    Route::post('/our-services/store', 'store')->name('admin.our_services.store');
    Route::get('/our-services/{id}/edit', 'edit')->name('admin.our_services.edit');
    Route::post('/our-services/{id}/update', 'update')->name('admin.our_services.update');
    Route::delete('/our-services/{id}/destroy', 'destroy')->name('admin.our_services.destroy');
    Route::post('/our-services/{id}/status', 'status')->name('admin.our_services.status');
});

Route::controller(OurTeamController::class)->group(function () {
    Route::get('/our-teams', 'index')->name('admin.our_teams.index');
    Route::get('/our-teams/create', 'create')->name('admin.our_teams.create');
    Route::post('/our-teams/store', 'store')->name('admin.our_teams.store');
    Route::get('/our-teams/{id}/edit', 'edit')->name('admin.our_teams.edit');
    Route::post('/our-teams/{id}/update', 'update')->name('admin.our_teams.update');
    Route::delete('/our-teams/{id}/destroy', 'destroy')->name('admin.our_teams.destroy');
    Route::post('/our-teams/{id}/status', 'status')->name('admin.our_teams.status');
});

Route::controller(OurOfficesController::class)->group(function () {
    Route::get('/our-offices', 'index')->name('admin.our_offices.index');
    Route::get('/our-offices/create', 'create')->name('admin.our_offices.create');
    Route::post('/our-offices/store', 'store')->name('admin.our_offices.store');
    Route::get('/our-offices/{id}/edit', 'edit')->name('admin.our_offices.edit');
    Route::post('/our-offices/{id}/update', 'update')->name('admin.our_offices.update');
    Route::delete('/our-offices/{id}/destroy', 'destroy')->name('admin.our_offices.destroy');
    Route::post('/our-offices/{id}/status', 'status')->name('admin.our_offices.status');
});

Route::get('/get-cities/{id}', [OurOfficesController::class, 'get_cities']);

Route::controller(CountryController::class)->group(function () {
    Route::get('/countries', 'index')->name('admin.countries.index');
    Route::get('/countries/create', 'create')->name('admin.countries.create');
    Route::post('/countries/store', 'store')->name('admin.countries.store');
    Route::get('/countries/{id}/edit', 'edit')->name('admin.countries.edit');
    Route::post('/countries/{id}/update', 'update')->name('admin.countries.update');
    Route::delete('/countries/{id}/destroy', 'destroy')->name('admin.countries.destroy');
    Route::post('/countries/{id}/status', 'status')->name('admin.countries.status');
});

Route::controller(CityController::class)->group(function () {
    Route::get('/cities', 'index')->name('admin.cities.index');
    Route::get('/cities/create', 'create')->name('admin.cities.create');
    Route::post('/cities/store', 'store')->name('admin.cities.store');
    Route::get('/cities/{id}/edit', 'edit')->name('admin.cities.edit');
    Route::post('/cities/{id}/update', 'update')->name('admin.cities.update');
    Route::delete('/cities/{id}/destroy', 'destroy')->name('admin.cities.destroy');
    Route::post('/cities/{id}/status', 'status')->name('admin.cities.status');
});

Route::controller(NewsletterController::class)->group(function () {
    Route::get('/newsletters', 'index')->name('admin.newsletters.index');
    Route::delete('/newsletters/{id}/destroy', 'destroy')->name('admin.newsletters.destroy');
});