<?php

use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\AuthController;
use App\Http\Controllers\Dashboard\CountryController;
use App\Http\Controllers\Dashboard\GiftController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\TagController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ReplacementCodeController;
use App\Http\Controllers\Dashboard\ShippingUnitController;
use App\Http\Controllers\Dashboard\MarketCategoryController;
use App\Http\Controllers\Dashboard\ChatRoomController;
use App\Http\Controllers\Dashboard\MessageController;
use App\Http\Controllers\Dashboard\BannerController;
use App\Http\Controllers\Dashboard\PageController;
use App\Http\Controllers\Dashboard\PereferenceController;
use App\Http\Controllers\Dashboard\RoomLevelController;
use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\Dashboard\PremiumController;
use App\Http\Controllers\Dashboard\PrivilegeController;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Dashboard\SettingsController;
use App\Http\Controllers\Dashboard\RedeemController;

use App\Http\Controllers\Market\Dashboard\CountryController as MarketCountryController;
use App\Http\Controllers\Market\Dashboard\CoupounController;
use App\Http\Controllers\Market\Dashboard\CustomerController;
//?market
use App\Http\Controllers\Market\Dashboard\HomeController as HomeMarketController;
use App\Http\Controllers\Market\Dashboard\MarketController;
use App\Http\Controllers\Market\Dashboard\OrderController;
use App\Http\Controllers\Market\Dashboard\ProductCategoryController;
use App\Http\Controllers\Market\Dashboard\ProductController as MarketProductController;
use App\Http\Controllers\Market\Dashboard\BannerController as MarketBannerController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
   //? guest routes
Route::get('change-locale/{locale}', function ($locale) {

    app()->setLocale($locale);

    session()->put('locale', $locale);

    return redirect()->back();

})->name('switch.lang');



//?without auth routes
Route::prefix('admin')->middleware(['guest'])->name('admin.')->group(function () {
    Route::get('/login',[AuthController::class,'login'])->name('login');
    Route::post('/login-post',[AuthController::class,'login_post'])->name('login.post');
});


//?auth routs
Route::prefix('admin')->middleware(['auth.active'])->name('admin.')->group(function () {

    Route::get('/home', [HomeController::class,'index'])->name('home');
    Route::get('/logout',[AuthController::class,'logout'])->name('logout');

    Route::post('/update-info',[AuthController::class,'updateBasicInfo'])->name('update.info');
    Route::post('/update-password',[AuthController::class,'updatePassword'])->name('update.password');
    Route::post('/update-email',[AuthController::class,'updateEmail'])->name('update.email');

    Route::get('/my-profile',[AuthController::class,'profile'])->name('profile');

    Route::patch('/update-fcm',[AdminController::class,'updateToken'])->name('update.fcm');
    Route::get('/get-notification',[AdminController::class,'get_notification']);

    //? room tags
    Route::resource('/tags',TagController::class);
    Route::get('/active-tag/{id}',[TagController::class,'activate_tag'])->name('active.tag');
    Route::get('/delete-tag/{id}',[TagController::class,'destroy'])->name('delete.tag');

    //?users
    Route::get('/users',[UserController::class,'usersV1'])->name('users');
    Route::get('/blocked/{id}',[UserController::class,'blocked_user'])->name('blocked.user');
    Route::get('/unblocked/{id}/{type}',[UserController::class,'unblocked_user'])->name('unblocked.user');
    Route::get('/user-delete/{id}',[UserController::class,'destroy'])->name('user.delete');
    Route::get('/user/{id}',[UserController::class,'show'])->name('user.show');

    //?admins
    Route::get('/admins',[UserController::class,'admins'])->name('admins');
    Route::get('/admin-create',[AdminController::class,'create'])->name('admin.create');
    Route::post('/admin-store',[AdminController::class,'store'])->name('admin.store');
    Route::get('/admin-edit/{id}',[AdminController::class,'edit'])->name('admin.edit');
    Route::post('/admin-update/{id}',[AdminController::class,'update'])->name('admin.update');
    Route::get('/admin/delete/{id}',[AdminController::class,'destroy'])->name('admin.delete');

    //?roles
    Route::resource('roles',RoleController::class);
    Route::get('/roles-delete/{id}',[RoleController::class,'destroy'])->name('roles.delete');


    //?countries
    Route::resource('/countries',CountryController::class);
    Route::get('/active-contry/{id}',[CountryController::class,'activate_country'])->name('active.country');
    Route::get('/famous-contry/{id}',[CountryController::class,'famous_country'])->name('famous.country');
    Route::get('/delete-country/{id}',[CountryController::class,'destroy'])->name('delete.country');

    //?gift categories
    Route::resource('/gift-categories',GiftController::class);
    Route::get('/activate-gift/{id}',[GiftController::class,'activate_cat'])->name('activate.gift.category');
    Route::get('/gifts',[GiftController::class,'gifts'])->name('gifts');
    Route::get('/activate-gift-item/{id}',[GiftController::class,'activate_gift'])->name('activate.gift.item');

    Route::get('/create-gift',[GiftController::class,'create_gift'])->name('create.gift');
    Route::post('/store-gift',[GiftController::class,'store_gift'])->name('store.gift');


    Route::get('/edit-gift/{id}',[GiftController::class,'edit_gift'])->name('edit.gift');
    Route::post('/update-gift/{id}',[GiftController::class,'update_gift'])->name('update.gift');

    Route::get('/category-list',[GiftController::class,'categoriesGiftList']);
    Route::get('/gift-delete/{id}',[GiftController::class,'delete_gift']);

    //?replacement codes
    Route::get('/replacement-codes',[ReplacementCodeController::class,'index'])->name('replacement.codes');
    Route::get('/create-replacement-codes',[ReplacementCodeController::class,'create'])->name('replacement.codes.create');
    Route::post('/store-replacement-codes',[ReplacementCodeController::class,'store'])->name('replacement.codes.store');
    Route::get('/edit-replacement-codes/{id}',[ReplacementCodeController::class,'edit'])->name('replacement.codes.edit');
    Route::put('/update-replacement-codes/{id}',[ReplacementCodeController::class,'update'])->name('replacement.codes.update');

    //?unit
    Route::get('/units',[ShippingUnitController::class,'index'])->name('units');
    Route::get('/create-unit',[ShippingUnitController::class,'create'])->name('unit.create');
    Route::post('/store-unit',[ShippingUnitController::class,'store'])->name('unit.store');
    Route::get('/activate-unit/{id}',[ShippingUnitController::class,'activate_unit'])->name('activate.unit');
    Route::get('/edit-unit/{id}',[ShippingUnitController::class,'edit'])->name('unit.edit');
    Route::put('/update-unit/{id}',[ShippingUnitController::class,'update'])->name('unit.update');

    //?market
    Route::get('/categories/{type}',[MarketCategoryController::class,'index'])->name('categories');
    Route::get('/create-category/{type}',[MarketCategoryController::class,'create'])->name('category.create');
    Route::post('/store-category',[MarketCategoryController::class,'store'])->name('category.store');
    Route::get('/activate-cat/{id}',[MarketCategoryController::class,'activate_cat'])->name('activate.cat');
    Route::get('/subcategories/{id}',[MarketCategoryController::class,'subcategories'])->name('subcategories');
    Route::get('/create-subcategory/{id}',[MarketCategoryController::class,'create_subcategory'])->name('subcategory.create');
    Route::post('/store-subcategory/{id}',[MarketCategoryController::class,'store_subcategory'])->name('subcategory.store');
    Route::get('/edit-subcategory/{id}',[MarketCategoryController::class,'edit_subcategory'])->name('subcategory.edit');
    Route::put('/update-subcategory/{id}',[MarketCategoryController::class,'update_subcategory'])->name('subcategory.update');

    Route::get('/patterns/{id}',[MarketCategoryController::class,'subcategory_patters'])->name('patterns');
    Route::get('/create-pattern/{id}',[MarketCategoryController::class,'create_pattern'])->name('create.pattern');
    Route::post('/store-pattern/{id}',[MarketCategoryController::class,'store_pattern'])->name('store.pattern');

    Route::get('/edit-pattern/{id}',[MarketCategoryController::class,'edit_pattern'])->name('edit.pattern');
    Route::put('/update-pattern/{id}',[MarketCategoryController::class,'update_pattern'])->name('update.pattern');

    Route::get('/products/{cat_id}',[ProductController::class,'index'])->name('products');
    Route::get('/create-product/{cat_id}',[ProductController::class,'create'])->name('create.product');
    Route::get('/edit-product/{id}',[ProductController::class,'edit'])->name('edit.product');
    Route::post('/update-product/{id}',[ProductController::class,'update'])->name('update.product');

    Route::post('/store-product/{cat_id}',[ProductController::class,'store'])->name('store.product');
    Route::get('/activate-product/{id}',[ProductController::class,'activate_product'])->name('activate.product');


    Route::get('/subcategory-list/{id}',[MarketCategoryController::class,'subcategoriesMarketList'])->name('subcategory.list');
    Route::get('/market-category-list',[MarketCategoryController::class,'categoriesMarketList'])->name('category.list');

    Route::get('/patterns-list/{id}',[MarketCategoryController::class,'patternsMarketList'])->name('patterns.list');

    Route::get('/product/{id}',[ProductController::class,'view'])->name('product.view');

    Route::get('/delete-product/{id}',[ProductController::class,'destroy'])->name('delete.product');

    //?rooms
    Route::get('/rooms',[ChatRoomController::class,'index'])->name('rooms');
    Route::get('/room-details/{id}',[ChatRoomController::class,'roomDetails'])->name('room.details');
    Route::get('/rooms-list',[BannerController::class,'chatRoomsList'])->name('rooms.list');
    Route::get('/room-delete/{id}',[ChatRoomController::class,'destroy'])->name('room.delete');

    Route::get('/room-levels',[RoomLevelController::class,'index'])->name('room.levels');
    Route::get('/create-room-levels',[RoomLevelController::class,'create'])->name('room.level.create');
    Route::post('/store-room-levels',[RoomLevelController::class,'store'])->name('room.level.store');

    Route::get('/edit-room-levels/{id}',[RoomLevelController::class,'edit'])->name('room.level.edit');
    Route::post('/update-room-levels/{id}',[RoomLevelController::class,'update'])->name('room.level.update');
    Route::get('/activate-level/{id}',[RoomLevelController::class,'activate_level'])->name('activate.level');
    Route::get('/destroy-level/{id}',[RoomLevelController::class,'destroy'])->name('delete.level');


    //?banners
    Route::get('/banners',[BannerController::class,'index'])->name('banners');
    Route::get('/banner-create',[BannerController::class,'create'])->name('banners.create');
    Route::post('/banner-store',[BannerController::class,'store'])->name('banners.store');

    Route::get('/banner-edit/{id}',[BannerController::class,'edit'])->name('banners.edit');
    Route::post('/banner-update/{id}',[BannerController::class,'update'])->name('banners.update');


    //?pereferences
    Route::get('/pereferences',[PereferenceController::class,'index'])->name('pereferences');
    Route::get('/create-pereference',[PereferenceController::class,'create'])->name('create.pereference');
    Route::get('/edit-pereference/{id}',[PereferenceController::class,'edit'])->name('edit.pereference');
    Route::post('/store-pereference',[PereferenceController::class,'store'])->name('store.pereference');
    Route::post('/update-pereference/{id}',[PereferenceController::class,'update'])->name('update.pereference');
    Route::get('/delete-pereference/{id}',[PereferenceController::class,'destroy'])->name('delete.pereference');


    //?pages
    Route::get('/pages',[PageController::class,'index'])->name('pages');
    Route::get('/page-edit/{id}',[PageController::class,'edit'])->name('page.edit');
    Route::put('/page-update/{id}',[PageController::class,'update'])->name('page.update');




    Route::get('/options/{id}',[PereferenceController::class,'options'])->name('options');
    Route::get('/create-option/{id}',[PereferenceController::class,'create_option'])->name('create.option');
    Route::post('/store-option/{id}',[PereferenceController::class,'store_option'])->name('store.option');


    Route::get('/edit-option/{id}',[PereferenceController::class,'edit_option'])->name('edit.option');
    Route::post('/update-option/{id}',[PereferenceController::class,'update_option'])->name('update.option');

    Route::get('/delete-option/{id}',[PereferenceController::class,'destroy_option'])->name('delete.option');

    Route::get('/messages',[MessageController::class,'messages'])->name('messsages');
    Route::get('/chat-layout/{id}',[MessageController::class,'view_message'])->name('chat.layout');
    Route::post('broadcast',[MessageController::class,'broadcast']);


    Route::get('/new-role',[RoleController::class,'create_new'])->name('new.role');
    Route::post('/store-new-role',[RoleController::class,'store_new'])->name('new.store.role');
    Route::get('/edit-new-role/{id}',[RoleController::class,'edit_new'])->name('new.edit.role');
    Route::post('/update-new-role/{id}',[RoleController::class,'update_new'])->name('new.update.role');


    Route::post('/update-gold/{id}',[UserController::class,'updateGoldValue'])->name('update.gold');


    //?notifications
    Route::get('/push-notification',[NotificationController::class,'index'])->name('push.notification');
    Route::post('/send-notification',[NotificationController::class,'sendTopicNotification'])->name('send.notification');
    Route::get('/all-notifications',[NotificationController::class,'all_notifications'])->name('all.notifications');
    Route::get('/view-notification/{id}',[NotificationController::class,'view_notification'])->name('view.notification');
    Route::get('/delete-notification/{id}',[NotificationController::class,'delete_notification'])->name('delete.notification');

    Route::get('/pusher-info',[HomeController::class,'pusherIcfoConnection']);


    //?premium
    Route::get('/premium-categories',[PremiumController::class,'categories'])->name('premium.categories');
    Route::get('/premium-privileges',[PremiumController::class,'privilegesList'])->name('premium.privileges');
    Route::get('/edit-premium-category/{id}',[PremiumController::class,'editCategory'])->name('edit.premium.category');
    Route::post('/update-premium-category/{id}',[PremiumController::class,'updateCategory'])->name('update.premium.category');
    Route::get('/activate-premium-category/{id}',[PremiumController::class,'activate_category'])->name('activate.premium.category');
    Route::get('/activate-premium-privilege/{id}',[PremiumController::class,'activate_privilege'])->name('activate.premium.privilege');
    Route::get('/premium-category-privilges/{id}',[PremiumController::class,'categoryPrivileges'])->name('premium.category.privilges');

    //?privilges

    //? premiume badge
    Route::get('/edit-privilge/{category_id}/{privilege_id}',[PrivilegeController::class,'editBadge'])->name('edit.privilge');
    Route::post('/update-privilge/{category_id}/{privilege_id}',[PrivilegeController::class,'updateBadge'])->name('update.privilge');

    Route::get('/edit-premium-privilge/{id}',[PremiumController::class,'editPrivilege'])->name('edit.premium.privilge');
    Route::post('/update-premium-privilge/{id}',[PremiumController::class,'updatePrivilege'])->name('update.premium.privilge');
    
    //?reports
    Route::get('/reports/{type}/{id}',[ReportController::class,'index'])->name('reports');
    Route::get('/report/{id}',[ReportController::class,'view'])->name('report.view');

    //?settings
    Route::get('/settings',[SettingsController::class,'index'])->name('settings.index');
    //?edit user count
    Route::get('/edit-user-count',[SettingsController::class,'editUserCount'])->name('edit.user.count');
    Route::post('/update-user-count',[SettingsController::class,'updateSettings'])->name('update.user.count');

    //?edit banner
    Route::get('/edit-banner',[SettingsController::class,'editUnitBanner'])->name('edit.banner');
    Route::post('/update-unit-banner',[SettingsController::class,'updateUnitBanner'])->name('update.unit.banner');

    //?edit app message
    Route::get('/edit-message/{type}',[SettingsController::class,'editUserMessage'])->name('edit.message');
    Route::post('/update-message/{type}',[SettingsController::class,'updateUserMessage'])->name('update.message');

    //?edit redeem requests
    Route::get('/redeem-requests/{type}',[RedeemController::class,'index'])->name('redeem.requests');

    Route::get('/redeem-request/{id}',[RedeemController::class,'view'])->name('redeem.request.view');
    Route::get('/accept-request/{id}',[RedeemController::class,'acceptRequest'])->name('accept.request');
    Route::get('/reject-request/{id}',[RedeemController::class,'rejectRequest'])->name('reject.request');
    //?deleteRequest
    Route::get('/delete-requests/{type}',[RedeemController::class,'deleteRequest'])->name('delete.requests');


    //?market
    Route::prefix('market')->name('market.')->group(function () {

        //?market home page
        Route::get('/',[HomeMarketController::class,'homePage'])->name('home');
        Route::get('/profile',[HomeMarketController::class,'profile'])->name('profile');
        Route::post('/update-basic-info',[MarketController::class,'updateInfo'])->name('update.info');
        Route::post('/update-contacts',[MarketController::class,'updateContactsInfo'])->name('update.contacts');
        Route::get('/working-times',[MarketController::class,'workingTime'])->name('working.times');
        Route::post('/update/working-times',[MarketController::class,'updateWorkingDayTime'])->name('update.working.times');


        //?banners
        Route::get('/banners',[MarketBannerController::class,'index'])->name('banners');
        Route::get('/banner-create',[MarketBannerController::class,'create'])->name('banners.create');
        Route::post('/banner-store',[MarketBannerController::class,'store'])->name('banners.store');
        Route::get('/banner-edit/{id}',[MarketBannerController::class,'edit'])->name('banners.edit');
        Route::post('/banner-update/{id}',[MarketBannerController::class,'update'])->name('banners.update');
        Route::get('/banner-delete/{id}',[MarketBannerController::class,'destroy'])->name('banners.delete');


        //?statistics
        Route::get('/statistics',[HomeMarketController::class,'homeStatics'])->name('statistics');

        Route::prefix('product')->name('product.')->group(function () {

            Route::get('/all',[MarketProductController::class,'allProducts'])->name('all');
            Route::get('/create',[MarketProductController::class,'create'])->name('create');
            Route::post('/store',[MarketProductController::class,'store'])->name('store');
            Route::get('/edit/{id}',[MarketProductController::class,'edit'])->name('edit');
            Route::put('/update/{id}',[MarketProductController::class,'update_product'])->name('update');
            //?product details
            Route::get('/{id}',[MarketProductController::class,'productDetails'])->name('details');
            Route::get('/delete/{id}',[MarketProductController::class,'destroyProduct'])->name('delete');

        });

        Route::prefix('coupon')->name('coupon.')->group(function () {
            Route::get('/all',[CoupounController::class,'index'])->name('all');
            Route::get('/create',[CoupounController::class,'create'])->name('create');
            Route::post('/store',[CoupounController::class,'store'])->name('store');
            Route::get('/edit/{id}',[CoupounController::class,'edit'])->name('edit');
            Route::post('/update/{id}',[CoupounController::class,'update'])->name('update');
            Route::get('/delete/{id}',[CoupounController::class,'destroy'])->name('delete');
        });

        Route::prefix('option')->name('option.')->group(function () {
            Route::get('/edit/{id}',[MarketProductController::class,'edit_option'])->name('edit');
            Route::put('/update/{id}',[MarketProductController::class,'update_option'])->name('update');
            Route::delete('/delete/{id}',[MarketProductController::class,'delete_option'])->name('delete');
            Route::get('/edit/prices/{id}',[MarketProductController::class,'edit_price_option'])->name('edit.prices');
            Route::post('/update/prices',[MarketProductController::class,'update_product_value'])->name('update.prices');
            //?edit_option_merge
            Route::get('/merge/{id}',[MarketProductController::class,'edit_option_merge'])->name('merge');

            //?edit optional
            Route::get('/optional/edit/{id}',[MarketProductController::class,'edit_optional_option'])->name('optional.edit');
            Route::put('/optional/update/{id}',[MarketProductController::class,'update_optional_option'])->name('optional.update');
        });



        Route::get('/categories',[ProductCategoryController::class,'index'])->name('category.all');
        Route::get('/categories/create',[ProductCategoryController::class,'create'])->name('category.create');
        Route::post('/categories/store',[ProductCategoryController::class,'store'])->name('category.store');
        Route::get('/categories/edit/{id}',[ProductCategoryController::class,'edit'])->name('category.edit');
        Route::post('/categories/update/{id}',[ProductCategoryController::class,'update'])->name('category.update');
        Route::get('/categories/delete/{id}',[ProductCategoryController::class,'destroy'])->name('category.delete');
        Route::get('/active-category/{id}',[ProductCategoryController::class,'activate_cat'])->name('activate.category');
        Route::get('/category-list',[ProductCategoryController::class,'categoriesList'])->name('categories.list');

        Route::prefix('customer')->name('customer.')->group(function () {
            Route::get('/all',[CustomerController::class,'index'])->name('all');
            Route::get('/customer/{id}',[CustomerController::class,'show'])->name('show');
        });

        //?OrderController
        Route::prefix('order')->name('order.')->group(function () {
            Route::get('/{type}',[OrderController::class,'index'])->name('index');
            Route::get('/edit/{id}',[OrderController::class,'edit'])->name('edit');
            Route::post('/update/{id}',[OrderController::class,'update'])->name('update');
            Route::get('/details/{id}',[OrderController::class,'viewOrder'])->name('details');
            Route::get('/delete/{id}',[OrderController::class,'destroy']);
        });

        //?countries
        Route::get('/countries',[MarketCountryController::class,'countries'])->name('countries');
        Route::get('/active/country/{id}',[MarketCountryController::class,'activate_country'])->name('active.country');

        Route::get('/cities/{id}',[MarketCountryController::class,'cities'])->name('cities');
        Route::get('/city/create/{id}',[MarketCountryController::class,'create'])->name('city.create');
        Route::post('/city/store/{id}',[MarketCountryController::class,'store'])->name('city.store');
        Route::get('/active/city/{id}',[MarketCountryController::class,'activate_city'])->name('active.city');
        Route::get('/city/delete/{id}',[MarketCountryController::class,'destroyCity'])->name('delete.city');

        Route::get('/city/edit/{id}',[MarketCountryController::class,'edit'])->name('city.edit');
        Route::post('/city/update/{id}',[MarketCountryController::class,'update'])->name('city.update');
        Route::post('/update-country-price/{country_id}',[MarketCountryController::class,'updateCountryPrice']);


        Route::get('/product-list',[ProductCategoryController::class,'productsList']);


    });


});



    Route::post('recieve',[MessageController::class,'recieve']);
    Route::post('/fetch-message/{chat_id}',[MessageController::class,'fetchMessages']);
    Route::post('/saveMessage/{chat_id}',[MessageController::class,'saveMessage']);

    // Route::get('event-generate', function () {
    //     \Artisan::call('event:generate');
    //     dd("event:generate");
    // });



