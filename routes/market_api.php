<?php
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Market\Api\AddressController;
use App\Http\Controllers\Market\Api\FavoriteController;
use App\Http\Controllers\Market\Api\HomeController;
use App\Http\Controllers\Market\Api\MarketController;
use App\Http\Controllers\Market\Api\OrderController;
use App\Http\Controllers\Market\Api\ProductController;
use App\Http\Controllers\Market\Api\ReviewController;
use Illuminate\Support\Facades\Route;


//?-------------Market-----------

Route::prefix('market')->middleware('throttle:60,1')->group(function () {

    Route::get('/home', [HomeController::class, 'homePage']);

    Route::get('/filters-products', [MarketController::class, 'filtersProductPage']);

    //?products
    Route::prefix('products')->group(function () {
        Route::post('/', [MarketController::class, 'getMarketProducts']);
        Route::get('/{id}', [ProductController::class, 'getProductDetails']);
        Route::get('/{id}/similar', [ProductController::class, 'getSimilarProducts']);
        Route::post('/{id}/options', [ProductController::class, 'getOptionsPrice']);
    });
});

Route::prefix('market')->middleware(['auth:sanctum', 'user.active', 'throttle:60,1'])->group(function () {

    //?order addresses
    Route::prefix('address')->group(function () {
        Route::post('/add', [AddressController::class, 'addAddress']);
        Route::get('/delete/{id}', [AddressController::class, 'deleteAddress']);
        Route::get('/edit/{id}', [AddressController::class, 'editAddress']);
        Route::post('/update/{id}', [AddressController::class, 'updateAddress']);
        Route::get('/cities', [AddressController::class, 'getCities']);
        Route::get('/areas/{id}', [AddressController::class, 'getAreasBycity']);
        Route::get('/countries',[AddressController::class,'getCountries']);
        //?getMyAddresses
        Route::get('/my', [AddressController::class, 'getMyAddresses']);
    });

    //?reviews
    Route::prefix('reviews')->group(function () {
        Route::post('/product/{id}', [ReviewController::class, 'addProductReview']);
        Route::post('/market/{id}', [ReviewController::class, 'addMarketReview']);
    });


    //?favorites
    Route::prefix('favorite')->group(function () {
        Route::get('/product/{id}', [FavoriteController::class, 'addProductToFavorite']);
        Route::get('/{type}', [FavoriteController::class, 'getMyFavorites']);
    });


    Route::prefix('order')->group(function () {
        Route::post('/add', [OrderController::class, 'store']);
        Route::get('/current', [OrderController::class, 'currentOrders']);
        Route::get('/previous', [OrderController::class, 'previousOrders']);
        Route::get('/{id}', [OrderController::class, 'showOrder']);
        Route::get('/cancel/{id}', [OrderController::class, 'cancelOrder']);
        Route::post('/apply/coupon', [OrderController::class, 'applyCoupon']);
    });

    //?reports
    Route::post('/report', [ReportController::class, 'reportContent']);
});

//?-------------Market-----------
