<?php

use App\Http\Controllers\GroupController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', '/groups')->name('dashboard');

    Route::get('groups', [GroupController::class, 'index'])->name('groups.index');
    Route::post('groups', [GroupController::class, 'store'])->name('groups.store');

    Route::middleware('can:view,group')->group(function () {
        Route::get('groups/{group}', [GroupController::class, 'show'])->name('groups.show');
        Route::put('groups/{group}', [GroupController::class, 'update'])->name('groups.update');
        Route::delete('groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');
    });
});

require __DIR__.'/settings.php';
