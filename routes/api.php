<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CMS\Selling\SellingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\CMS\About\AboutController;
use App\Http\Controllers\Api\CMS\Blog\BlogController;
use App\Http\Controllers\Api\CMS\Buying\BuyingController;
use App\Http\Controllers\Api\CMS\Commercial\CommercialController;
use App\Http\Controllers\Api\CMS\Contact\ContactController;
use App\Http\Controllers\Api\CMS\Home\HomeController;
use App\Http\Controllers\Api\CMS\Join\JoinController;
use App\Http\Controllers\Api\CMS\MoreGives\MoreGivesController;
use App\Http\Controllers\Api\CMS\OurOffice\OurOfficeController;
use App\Http\Controllers\Api\CMS\Team\TeamController;
use App\Http\Controllers\Api\CMS\UnitedRealState\UnitedRealStateController;
use App\Http\Controllers\Api\DynamicPageController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\SitesettingController;
use App\Http\Controllers\Api\SocialLinkController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


//Social Login
Route::post('/social-login', [SocialAuthController::class, 'socialLogin']);

//Register API
Route::controller(RegisterController::class)->prefix('users/register')->group(function () {
    // User Register
    Route::post('/', 'userRegister');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');
});

//Login API
Route::controller(LoginController::class)->prefix('users/login')->group(function () {

    // User Login
    Route::post('/', 'userLogin');

    // Verify Email
    Route::post('/email-verify', 'emailVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    //Reset Password
    Route::post('/reset-password', 'resetPassword');
});

Route::controller(SitesettingController::class)->group(function () {
    Route::get('/site-settings', 'siteSettings');
});

//Dynamic Page
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('/dynamic-pages', 'dynamicPages');
    Route::get('/dynamic-pages/single/{slug}', 'single');
});

//Social Links
Route::controller(SocialLinkController::class)->group(function () {
    Route::get('/social-links', 'socialLinks');
});

//FAQ APIs
Route::controller(FaqController::class)->group(function () {
    Route::get('/faq/all', 'FaqAll');
});

//Home Page

Route::controller(HomeController::class)->group(function () {
    Route::get('/home_banner','home_banner');
    Route::get("/home_choose","home_choose");
});

//Buying page

Route::controller(BuyingController::class)->group(function () {
    Route::get('/buying_banner','buying_banner');
});

//Selling page

Route::controller(SellingController::class)->group(function () {
    Route::get('/selling_banner','selling_banner');
});

//Commercial page

Route::controller(CommercialController::class)->group(function () {
    Route::get('/commercial_banner','commercial_banner');
});

//Contact page

Route::controller(ContactController::class)->group(function () {
    Route::get('/contact_banner','contact_banner');
});

//Join page

Route::controller(JoinController::class)->group(function () {
    Route::get('/join_banner','join_banner');
});

//About page

Route::controller(AboutController::class)->group(function () {
    Route::get('/about_banner','about_banner');
});

//Team page

Route::controller(TeamController::class)->group(function () {
    Route::get('/team_banner','team_banner');
});

//BLog page

Route::controller(BlogController::class)->group(function () {
    Route::get('/blog_banner','blog_banner');
});

//More Gives page

Route::controller(MoreGivesController::class)->group(function () {
    Route::get('/more_gives_banner','more_gives_banner');
    Route::get("/more_gives_purpose","more_gives_purpose");
});


//More Gives page

Route::controller(UnitedRealStateController::class)->group(function () {
    Route::get('/united_real_state_banner','united_real_state_banner');
});

//Our Office page

Route::controller(OurOfficeController::class)->group(function () {
    Route::get('/our_office_banner','our_office_banner');
});

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('/data', 'userData');
        Route::post('/data/update', 'userUpdate');
        Route::post('/password/change', 'passwordChange');
        Route::post('/logout', 'logoutUser');
        Route::delete('/delete', 'deleteUser');
    });
});
