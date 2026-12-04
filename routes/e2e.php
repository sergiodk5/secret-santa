<?php

use App\Http\Controllers\Testing\EndToEndController;
use Illuminate\Support\Facades\Route;

Route::prefix('__e2e')->group(function () {
    Route::post('users', [EndToEndController::class, 'createUser']);
    Route::post('login', [EndToEndController::class, 'login']);
    Route::post('groups', [EndToEndController::class, 'createGroup']);
    Route::get('mails', [EndToEndController::class, 'mails']);
});
