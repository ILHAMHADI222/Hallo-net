<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\hallonetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TermsController;
use Illuminate\Support\Facades\Route;

// Route default diarahkan ke HallonetController
Route::get('/', [hallonetController::class, 'index'])->name('home');

// // (opsional) route lain jika ingin akses langsung juga via /hallonet
// Route::get('/hallonet', [HallonetController::class, 'hallonet']);

Route::get('/about-us', [AboutController::class, 'about'])
     ->name('about');
Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran');
Route::get('/syarat-ketentuan', [TermsController::class, 'index'])->name('terms');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran');
// Route::post('/ajax/check', [PaymentController::class, 'check'])->name('pembayaran.check');
Route::get('/ajax/channels', [PaymentController::class, 'channels'])->name('ajax.channels'); // opsional
// Route::post('/ajax/token', [PaymentController::class, 'token'])->name('pembayaran.token');
Route::post('/payments/tripay/callback', [PaymentController::class, 'callback'])->name('tripay.callback');
Route::post('/ajax/check', [PaymentController::class, 'check'])->name('pembayaran.check');
Route::post('/ajax/token', [PaymentController::class, 'token'])->name('pembayaran.token');

// Debug endpoint untuk lihat channel (biar gampang ngecek API key)
Route::get('/debug/tripay/channels', function () {
    $url = config('services.tripay.mode') === 'sandbox'
        ? 'https://tripay.co.id/api-sandbox/merchant/payment-channel'
        : 'https://tripay.co.id/api/merchant/payment-channel';

    $res = Illuminate\Support\Facades\Http::withHeaders([
        'Authorization' => 'Bearer '.config('services.tripay.api_key'),
    ])->get($url);

    return response()->json($res->json(), $res->status());
});
