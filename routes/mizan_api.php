<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\OurTeamsController;
use App\Http\Controllers\Api\OurOfficesController;
use App\Http\Controllers\Api\OurServicesController;
use App\Http\Controllers\Api\CountryAndCityController;
use App\Http\Controllers\Api\NewsletterController;

Route::controller(CountryAndCityController::class)->group(function () {
    Route::get('/countries', 'getCountry');
    Route::get('/states', 'getState');
    Route::get('/cities', 'getCity');
});

Route::controller(OurServicesController::class)->group(function () {
    Route::get('/our-services', 'ourServices');
});

Route::controller(BlogController::class)->group(function () {
    Route::get('/blogs', 'getBlogs');
    Route::get('/blog/{slug}', 'getBlog');
});

Route::controller(OurTeamsController::class)->group(function () {
    Route::get('/our-teams', 'ourTeams');
    Route::get('/our-team/{id}', 'ourTeam');
});

Route::controller(OurOfficesController::class)->group(function () {
    Route::get('/our-offices', 'ourOffices');
    Route::get('/our-office/{id}', 'ourOffice');
});

Route::controller(NewsletterController::class)->group(function () {
    Route::post('/newsletter', 'newsletter');
});