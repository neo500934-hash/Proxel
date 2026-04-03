<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\CommercialServiceRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
| Visiting / with no locale prefix redirects to /fr (or session/browser pref).
*/

Route::get('/', function () {
    $locale = session('locale', 'fr');
    return redirect('/' . $locale);
});

/*
|--------------------------------------------------------------------------
| Language Switch API (no locale prefix needed)
|--------------------------------------------------------------------------
*/
Route::post('/api/language/switch', [LanguageController::class, 'switch'])
    ->name('language.switch');

// Temporary test route to verify mail sending (remove in production)
Route::get('/mail-test', function () {
    try {
        \Illuminate\Support\Facades\Mail::raw('Test email from application at ' . now(), function ($message) {
            $message->to('imerdjaouicad@gmail.com')
                ->subject('Test email from app');
        });

        return response('Mail sent (no exception). Check inbox/spam.', 200);
    } catch (\Throwable $e) {
        // try fallback to TLS/587
        try {
            config([
                'mail.mailers.smtp.encryption' => 'tls',
                'mail.mailers.smtp.port' => 587,
            ]);

            \Illuminate\Support\Facades\Mail::raw('Test email (fallback) from application at ' . now(), function ($message) {
                $message->to('imerdjaouicad@gmail.com')
                    ->subject('Test email from app (fallback)');
            });

            return response('Mail sent using fallback (TLS/587). Check inbox/spam.', 200);
        } catch (\Throwable $e2) {
            return response('Mail failed: ' . $e->getMessage() . ' | Fallback failed: ' . $e2->getMessage(), 500);
        }
    }
})->name('mail.test');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'blank'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/blank', [AdminController::class, 'blank'])->name('blank');
    Route::get('/buttons', [AdminController::class, 'buttons'])->name('buttons');
    Route::get('/forms', [AdminController::class, 'forms'])->name('forms');
    Route::get('/cards', [AdminController::class, 'cards'])->name('cards');
    Route::get('/typography', [AdminController::class, 'typography'])->name('typography');
    Route::get('/icons', [AdminController::class, 'icons'])->name('icons');
    Route::get('/charts', [AdminController::class, 'charts'])->name('charts');
    Route::get('/maps', [AdminController::class, 'maps'])->name('maps');
});

/*
|--------------------------------------------------------------------------
| Localized Routes
|--------------------------------------------------------------------------
| All routes are grouped under /{locale} and pass through the SetLocale
| middleware which validates the locale, sets it, and persists it.
*/
Route::prefix('{locale}')
    ->where(['locale' => 'en|fr'])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', function () {
            return view('home');
        })->name('home');

        Route::get('/service', function () {
            return view('service');
        })->name('service');

        // Service request submission from the wizard
        Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service.request.store');

        // Commercial service request submission (from commercial wizard)
        Route::post('/service-commercial-request', [CommercialServiceRequestController::class, 'store'])->name('commercial.request.store');

        Route::get('/empty', function () {
            return view('empty');
        })->name('empty');
    });
