<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\BannerUnitController;
use App\Http\Controllers\PaymentBannerController;
use App\Http\Controllers\PaymentBannerV1Controller;
use App\Models\Page;
use App\Events\TestEvent;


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


Route::get('/test-broadcast', function () {
    broadcast(new TestEvent('📢 Hello from Laravel!'));
    return 'Event has been broadcasted!';
});
Route::get('/', function () {
    return view('welcome');
});

Route::get('/event', function () {
    return view('testevent');
});

Route::get('/pay',[PaymentController::class,'callBackPayment']);



Route::get('en/privacy',function(){
    $page = Page::find(2);
    return view('privacy',["page"=>$page,"lang"=>"en"]);
});


Route::get('ar/privacy',function(){
    $page = Page::find(2);
    return view('privacy',["page"=>$page,"lang"=>"ar"]);
});


Route::get('/verify-phone', function () {
    return view('verification-pay.verify-phone');
})->name('verify.phone.get');
Route::post('/verify-phone-post',[BannerUnitController::class,'verifyPhone'])->name('verify.phone');
Route::post('/verify-code-post',[BannerUnitController::class,'verifyCode'])->name('verify.code');
Route::get('/verify-code', function () {
    return view('verification-pay.verify-code');
});

Route::get('/buy/coins',[BannerUnitController::class,'coinForm'])->name('coins.form');
Route::post('/payment/coins',[PaymentBannerController::class,'initiatePaymentPage'])->name('payment.coins');
Route::post('/paytabs_return_url/{id}',[PaymentBannerController::class,'successOrFailPayment']);

Route::get('/success',[PaymentBannerController::class,'success'])->name('success');
Route::get('/faild',[PaymentBannerController::class,'faild'])->name('faild');


//Payment v1
Route::post('/urway-pay',[PaymentBannerV1Controller::class,'initPaymentLink'])->name('urway.payment');
Route::get('/callback-url/{id}',[PaymentBannerV1Controller::class,'callBackReturnUrl']);
Route::post('/verify-id',[BannerUnitController::class,'verifyPostID'])->name('verify.id');




Route::get('/test-storage', function () {
    $path = storage_path('framework/cache/test.txt');
    try {
        file_put_contents($path, 'Test write');
        return '✅ Storage writable!';
    } catch (\Exception $e) {
        return '❌ Error: ' . $e->getMessage();
    }
});


Route::webhooks('pusher/webhook');
