<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Portfolio & Contact Form
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

// Authenticated & Owner-Only Dashboard Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::middleware(['owner'])->group(function () {
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::get('/inbox', [MessageController::class, 'index'])->name('inbox.index');
        Route::patch('/inbox/{message}/read', [MessageController::class, 'markAsRead'])->name('inbox.read');
        Route::delete('/inbox/{message}', [MessageController::class, 'destroy'])->name('inbox.destroy');
    });
});

require __DIR__.'/settings.php';
// require __DIR__.'/auth.php';