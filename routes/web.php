<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;


// Redirect the home page to login
Route::get('/', function () {
    return redirect()->route('login');
});

//authentication required routes
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Dashboard Route ---
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    //--equipment CRUD routes---
    Route::resource('equipment', EquipmentController::class);
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');

    // --- Report Routes ---
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // --- Profile Routes (from Laravel Breeze) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Include authentication routes (login, register, logout, etc.)
require __DIR__.'/auth.php';
