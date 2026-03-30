<?php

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
use App\Http\Controllers\AuthController;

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

Route::view('/admin', 'admin.dashboard')->name('admin.dashboard')->middleware('auth');
// Admin: list service requests (auth protected)
Route::get('/admin/service-requests', function () {
    $requests = \App\Models\ServiceRequest::latest()->get();
    return view('admin.service_requests', compact('requests'));
})->name('admin.service_requests')->middleware('auth');

Route::get('/admin/commercial-service-requests', function () {
    $requests = \App\Models\CommercialServiceRequest::latest()->get();
    return view('admin.commercial_service_requests', compact('requests'));
})->name('admin.commercial_service_requests')->middleware('auth');

// Admin: show single service request details (auth protected)
Route::get('/admin/service-requests/{id}', function ($id) {
    $r = \App\Models\ServiceRequest::findOrFail($id);
    return view('admin.service_request_detail', ['request' => $r]);
})->name('admin.service_request.show')->middleware('auth');

Route::get('/admin/commercial-service-requests/{id}', function ($id) {
    $r = \App\Models\CommercialServiceRequest::findOrFail($id);
    return view('admin.commercial_service_request_detail', ['request' => $r]);
})->name('admin.commercial_service_request.show')->middleware('auth');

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

// Auth routes (simple)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
