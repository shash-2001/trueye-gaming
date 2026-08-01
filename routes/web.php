<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminCrudController;
use App\Http\Controllers\Admin\AdminSlotController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SlotsApiController;
use Illuminate\Support\Facades\Route;

// Public site
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/games', [PageController::class, 'games'])->name('games');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/booking', [PageController::class, 'booking'])->name('booking');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');

// Live slots polling endpoint
Route::get('/api/slots', SlotsApiController::class)->name('api.slots');

// Admin auth
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin panel (session auth)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Slot manager
    Route::get('/slots', [AdminSlotController::class, 'index'])->name('slots');
    Route::post('/slots', [AdminSlotController::class, 'store'])->name('slots.store');
    Route::put('/slots/{booking}', [AdminSlotController::class, 'update'])->name('slots.update');
    Route::delete('/slots/{booking}', [AdminSlotController::class, 'destroy'])->name('slots.destroy');

    // CRUD: consoles, games, pricing
    Route::get('/consoles', [AdminCrudController::class, 'consoles'])->name('consoles');
    Route::post('/consoles', [AdminCrudController::class, 'storeConsole'])->name('consoles.store');
    Route::put('/consoles/{console}', [AdminCrudController::class, 'updateConsole'])->name('consoles.update');
    Route::delete('/consoles/{console}', [AdminCrudController::class, 'destroyConsole'])->name('consoles.destroy');

    Route::get('/games', [AdminCrudController::class, 'games'])->name('games');
    Route::post('/games', [AdminCrudController::class, 'storeGame'])->name('games.store');
    Route::put('/games/{game}', [AdminCrudController::class, 'updateGame'])->name('games.update');
    Route::delete('/games/{game}', [AdminCrudController::class, 'destroyGame'])->name('games.destroy');

    Route::get('/pricing', [AdminCrudController::class, 'pricing'])->name('pricing');
    Route::put('/pricing/{plan}', [AdminCrudController::class, 'updatePricing'])->name('pricing.update');

    // Enquiries
    Route::get('/enquiries', [AdminController::class, 'enquiries'])->name('enquiries');
    Route::put('/enquiries/{enquiry}', [AdminController::class, 'updateEnquiry'])->name('enquiries.update');

    // FAQs & Reviews
    Route::get('/content', [AdminContentController::class, 'index'])->name('content');
    Route::post('/content/faq', [AdminContentController::class, 'storeFaq'])->name('content.faq.store');
    Route::put('/content/faq/{faq}', [AdminContentController::class, 'updateFaq'])->name('content.faq.update');
    Route::delete('/content/faq/{faq}', [AdminContentController::class, 'destroyFaq'])->name('content.faq.destroy');
    Route::post('/content/review', [AdminContentController::class, 'storeReview'])->name('content.review.store');
    Route::put('/content/review/{review}', [AdminContentController::class, 'updateReview'])->name('content.review.update');
    Route::delete('/content/review/{review}', [AdminContentController::class, 'destroyReview'])->name('content.review.destroy');

    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});
