<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) return redirect()->route('dashboard');
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('projects', ProjectController::class);

    Route::prefix('projects/{project}')->name('projects.')->group(function () {
        Route::post('/tasks',              [TaskController::class, 'store'])->name('tasks.store');
        Route::put('/tasks/{task}',        [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}',     [TaskController::class, 'destroy'])->name('tasks.destroy');

        Route::post('/boards',             [BoardController::class, 'store'])->name('boards.store');
        Route::delete('/boards/{board}',   [BoardController::class, 'destroy'])->name('boards.destroy');
    });

    Route::post('/tasks/{task}/move', [TaskController::class, 'move'])->name('tasks.move');

    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
