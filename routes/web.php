<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminContactMessageController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPlanController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminVoucherController;
use App\Http\Controllers\AdminVoucherOrderController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\VoucherOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
Route::get('/plans/{internetPlan:slug}', [PlanController::class, 'show'])->name('plans.show');
Route::get('/buy-voucher/{internetPlan:slug?}', [VoucherOrderController::class, 'create'])->name('voucher-orders.create');
Route::post('/buy-voucher', [VoucherOrderController::class, 'makePayment'])
	->middleware('throttle:15,1')
	->name('voucher-payment');
Route::get('/payment/callback', [VoucherOrderController::class, 'callback'])->name('payment.callback');
Route::get('/payment/success', [VoucherOrderController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [VoucherOrderController::class, 'failed'])->name('payment.failed');


Route::get('/contact', [ContactMessageController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactMessageController::class, 'store'])
	->middleware('throttle:8,1')
	->name('contact.store');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])
	->middleware('throttle:6,1')
	->name('login.store');

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
	Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
	Route::get('/plans', [AdminDashboardController::class, 'plans'])->name('plans');
	Route::get('/vouchers/create', [AdminVoucherController::class, 'create'])->name('vouchers.create');
	Route::post('/vouchers', [AdminVoucherController::class, 'store'])->name('vouchers.store');
	Route::post('/vouchers/import', [AdminVoucherController::class, 'import'])->name('vouchers.import');
	Route::get('/voucher-orders', [AdminDashboardController::class, 'voucherOrders'])->name('voucher-orders');
	Route::get('/contact-messages', [AdminDashboardController::class, 'contactMessages'])->name('contact-messages');
	Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings');
	Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

	Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('plans.create');
	Route::post('/plans', [AdminPlanController::class, 'store'])->name('plans.store');
	Route::get('/plans/{internetPlan}/edit', [AdminPlanController::class, 'edit'])->name('plans.edit');
	Route::put('/plans/{internetPlan}', [AdminPlanController::class, 'update'])->name('plans.update');

	Route::get('/voucher-orders/{voucherOrder}/edit', [AdminVoucherOrderController::class, 'edit'])->name('voucher-orders.edit');
	Route::put('/voucher-orders/{voucherOrder}', [AdminVoucherOrderController::class, 'update'])->name('voucher-orders.update');

	Route::get('/contact-messages/{contactMessage}/edit', [AdminContactMessageController::class, 'edit'])->name('contact-messages.edit');
	Route::put('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'update'])->name('contact-messages.update');
	Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
});
