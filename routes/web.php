<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PesanKontak;
use App\Http\Controllers\Admin\InfoOperasionalController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\jam_operasional;

// ====================
// FRONTEND ROUTES
// ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('frontend.about');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu'); 
Route::get('/event', [HomeController::class, 'events'])->name('frontend.events');
// HAPUS INI KARENA METHOD TIDAK ADA DI CONTROLLER:
// Route::get('/event/{id}', [HomeController::class, 'eventDetail'])->name('frontend.event.detail');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('frontend.gallery');
Route::get('/lokasi', [HomeController::class, 'location'])->name('location'); // PASTIKAN INI 'lokasi' bukan 'location'
Route::get('/kontak', [HomeController::class, 'contact'])->name('frontend.contact');
Route::post('/kontak', [HomeController::class, 'contactSubmit'])->name('frontend.contact.submit');

// ====================
// ADMIN ROUTES
// ====================
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    
    // Protected Admin Routes
    Route::middleware(['auth:admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        
        // Menu Routes
        Route::resource('menu', MenuController::class);
        Route::post('menu/{menu}/status', [MenuController::class, 'updateStatus'])->name('menu.updateStatus');
        
        // Event Routes
        Route::resource('event', EventController::class);
        Route::post('event/{event}/status', [EventController::class, 'updateStatus'])->name('event.updateStatus');
        
        // Galeri Routes
        Route::resource('galeri', GaleriController::class);
        Route::post('galeri/{galeri}/status', [GaleriController::class, 'updateStatus'])->name('galeri.updateStatus');
        
        // Pesan Kontak Routes
        Route::resource('pesankontak', PesanKontakController::class)->only(['index', 'show', 'destroy']);
        Route::post('pesankontak/{pesanKontak}/status', [PesanKontakController::class, 'updateStatus'])->name('pesankontak.updateStatus');
        Route::get('pesankontak/export', [PesanKontakController::class, 'export'])->name('pesankontak.export');
        
        // Info Operasional Routes
        Route::resource('infooperasional', InfoOperasionalController::class);
        Route::post('infooperasional/{infoOperasional}/status', [InfoOperasionalController::class, 'updateStatus'])->name('infooperasional.updateStatus');
        
        // Settings Routes
        Route::get('settings', [SettingController::class, 'index'])->name('setting.index');
        Route::get('settings/{group}/edit', [SettingController::class, 'editGroup'])->name('setting.editGroup');
        Route::put('settings/{group}', [SettingController::class, 'updateGroup'])->name('setting.updateGroup');
        Route::get('settings/create', [SettingController::class, 'create'])->name('setting.create');
        Route::post('settings', [SettingController::class, 'store'])->name('setting.store');
        Route::get('settings/{setting}/edit', [SettingController::class, 'edit'])->name('setting.edit');
        Route::put('settings/{setting}', [SettingController::class, 'update'])->name('setting.update');
        Route::delete('settings/{setting}', [SettingController::class, 'destroy'])->name('setting.destroy');
    });
});

// Test route
Route::get('/test-route', function() {
    return "Test Route Works!";
});

Route::get("/health-check", function() {
    return "System is working! " . date("Y-m-d H:i:s");
});

// Debug route untuk testing lokasi
Route::get('/debug-location', function() {
    $controller = new App\Http\Controllers\HomeController();
    return $controller->location();
});