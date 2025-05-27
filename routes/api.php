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
use App\Http\Controllers\Api\Contact\ContactController as ContactContactController;
use App\Http\Controllers\Api\DynamicPageController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\Seller\SellerController;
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
   Route::get('/get_home','getHome');
});

//Buying page

Route::controller( BuyingController::class)->group(function () {
    Route::get('/get_buying','getBuying');
});

//Selling page

Route::controller(SellingController::class)->group(function () {
    Route::get('/get_selling','getSelling');
});

//Commercial page

Route::controller(CommercialController::class)->group(function () {
    Route::get('/get_commercial','getCommercial');
});

//Contact page

Route::controller(ContactController::class)->group(function () {
    Route::get('/get_contact','getContact');
});

//Join page

Route::controller(JoinController::class)->group(function () {
    Route::get('/get_join','getJoin');
});

//About page

Route::controller(AboutController::class)->group(function () {
    Route::get('/get_about','getAbout');
});

//Team page

Route::controller(TeamController::class)->group(function () {
    Route::get('/get_team','getTeam');
});

//BLog page

Route::controller(BlogController::class)->group(function () {
    Route::get('/get_blog','getBlog');
});

//More Gives page

Route::controller(MoreGivesController::class)->group(function () {
    Route::get('/get_more_gives','getMoreGives');
});


//More Gives page

Route::controller(UnitedRealStateController::class)->group(function () {
    Route::get('/get_united_real_state','getUniteRealState');
});

//Our Office page

Route::controller(OurOfficeController::class)->group(function () {
    Route::get('/get_our_office','getOurOffice');
});
Route::post("/contact_store",[ContactContactController::class,'store']);
Route::post("/seller_store",[SellerController::class,'store']);

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('/data', 'userData');
        Route::post('/data/update', 'userUpdate');
        Route::post('/password/change', 'passwordChange');
        Route::post('/logout', 'logoutUser');
        Route::delete('/delete', 'deleteUser');
    });
    
});
