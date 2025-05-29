<?php

use App\Http\Controllers\Web\Backend\Seller\SellerController;
use App\Http\Controllers\Web\Backend\CMS\About\AboutMoreGivesController;
use App\Http\Controllers\Web\Backend\CMS\UnitedRealState\UnitedRealStateLeaderController;
use App\Http\Controllers\Web\Backend\Contact\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\CMS\Banner\BannerController;
use App\Http\Controllers\Web\Backend\CMS\Buying\BuyersController;
use App\Http\Controllers\Web\Backend\CMS\Home\HomeChooseController;
use App\Http\Controllers\Web\Backend\CMS\Join\JoinChooseController;
use App\Http\Controllers\Web\Backend\CMS\Buying\WhyBuyingController;
use App\Http\Controllers\Web\Backend\CMS\Overview\OverviewController;
use App\Http\Controllers\Web\Backend\CMS\Selling\WhySellingController;
use App\Http\Controllers\Web\Backend\CMS\MoreGives\MoreGivesPurposeController;
use App\Http\Controllers\Web\Backend\CMS\Commercial\CommercialChooseController;
use App\Http\Controllers\Web\Backend\CMS\Commercial\CommercialPropertiesController;
use App\Http\Controllers\Web\Backend\CMS\Commercial\SuccessStoryController;
use App\Http\Controllers\Web\Backend\CMS\ContactFormContent\ContactFormContentController;
use App\Http\Controllers\Web\Backend\CMS\Home\TestimonialController;
use App\Http\Controllers\Web\Backend\CMS\Join\JoinOurMissionController;
use App\Http\Controllers\Web\Backend\CMS\Join\WhyJoinController;
use App\Http\Controllers\Web\Backend\CMS\MoreGives\MoreGivesContactController;
use App\Http\Controllers\Web\Backend\CMS\Selling\ClientController;
use App\Http\Controllers\Web\Backend\CMS\UnitedRealState\UnitedRealStateIntroController;
use App\Models\SuccessStory;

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
        Route::post('/update','update')->name('update');
    });

    Route::controller(MoreGivesPurposeController::class)->prefix('more_gives/purpose')->name('more_gives.purpose.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::post('/update','update')->name('update');
    });

    Route::controller(CommercialChooseController::class)->prefix('commercial/choose')->name('commercial.choose.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::post('/update','update')->name('update');
    });
    Route::controller(JoinChooseController::class)->prefix('join/choose')->name('join.choose.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::post('/update','update')->name('update');
    });
    Route::controller(OverviewController::class)->prefix('overview/')->name('overview.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
    });


    Route::controller(WhyBuyingController::class)->prefix('buying/why_buying')->name('buying.why_buying.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });
    Route::controller(BuyersController::class)->prefix('buying/buyer')->name('buying.buyer.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });

    Route::controller(WhySellingController::class)->prefix('selling/why_selling')->name('selling.why_selling.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });
    Route::controller(ClientController::class)->prefix('selling/client')->name('selling.client.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });

    Route::controller(CommercialPropertiesController::class)->prefix('commercial/properties')->name('commercial.properties.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });
    Route::controller(SuccessStoryController::class)->prefix('commercial/success_story')->name('commercial.success_story.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });
    Route::controller(TestimonialController::class)->prefix('home/testimonial')->name('home.testimonial.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");
    });

    Route::controller(WhyJoinController::class)->prefix('join/why')->name('join.why.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");

        Route::post("/content","content")->name("content");
    });



    Route::controller(JoinOurMissionController::class)->prefix('join/mission')->name('join.mission.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");

        Route::post("/content","content")->name("content");
    });

    Route::controller(UnitedRealStateIntroController::class)->prefix('united_real_state/introduce')->name('united_real_state.introduce.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::get("/create","create")->name("create");
        Route::post("/store","store")->name("store");
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}','update')->name('update');
        Route::delete('/delete/{id}','destroy')->name('destroy');
        Route::post("/change_status/{id}","changStatus")->name("change_status");

        Route::post("/content","content")->name("content");
    });

     Route::controller(UnitedRealStateLeaderController::class)->prefix('united_real_state/leader')->name('united_real_state.leader.')->group(function (){
        Route::get('/', 'index')->name('index');

        Route::post("/content","content")->name("content");
    });

    Route::controller(AboutMoreGivesController::class)->prefix('about/more_gives')->name('about.more_gives.')->group(function (){
        Route::get('/', 'index')->name('index');

        Route::post("/content","content")->name("content");
    });


    Route::controller(ContactFormContentController::class)->prefix('contact_form_content.')->name('contact_form_content.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::post('/content','content')->name('content');
    });
    Route::controller(MoreGivesContactController::class)->prefix('more_gives_contact.')->name('more_gives_contact.')->group(function (){
        Route::get('/', 'index')->name('index');
        Route::post('/content','content')->name('content');
    });
});
Route::controller(ContactController::class)->name('admin.contact.')->group(function(){
    Route::get('/contacts','index')->name('index');
    Route::delete('/contact/destroy/{id}','destroy')->name('destroy');
});
Route::controller(SellerController::class)->name('admin.seller.')->group(function(){
    Route::get('/sellers','index')->name('index');
    Route::delete('/seller/destroy/{id}','destroy')->name('destroy');
});
