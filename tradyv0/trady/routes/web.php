<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| All routes just serve the blade view — auth/role protection is enforced
| client-side (localStorage token check) AND server-side on every API call
| via Sanctum + CheckRole middleware in api.php.
|--------------------------------------------------------------------------
*/

// ── Public pages ──────────────────────────────────────────────────────────
Route::get('/', fn () => view('index'));
Route::get('/search', fn () => view('search'));
Route::get('/product', fn () => view('product-details'));   // uses ?id= query param
Route::get('/cart', fn () => view('cart'));
Route::get('/checkout', fn () => view('checkout'));
Route::get('/card-recharge', fn () => view('card-recharge'));
Route::get('/orders', fn () => view('orders'));
Route::get('/notifications', fn () => view('notifications'));
Route::get('/messages', fn () => view('messages'));
Route::get('/tracking', fn () => view('tracking'));
Route::get('/live-tracking', fn () => view('live-tracking'));
Route::get('/categories/{slug}', fn () => view('categories.show'));
Route::get('/factories/{id}', [SupplierProfileController::class, 'factory'])->where('id', '[A-Za-z0-9-]+')->name('factories.show');
Route::get('/stores/{id}', [SupplierProfileController::class, 'store'])->where('id', '[A-Za-z0-9-]+')->name('stores.show');
Route::get('/special-order', fn () => view('special-order'))->name('special-order.create');

// ── Role-protected pages (client-side redirect if wrong role) ─────────────
// Admin: page JS already checks localStorage role === 'admin' and redirects
Route::get('/admin', fn () => view('admin'));

// Seller: page JS checks localStorage role === 'seller' and redirects
Route::get('/seller', fn () => view('seller'));
