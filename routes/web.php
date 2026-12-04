<?php

use App\Http\Controllers\AppearanceController;
use App\Http\Controllers\DrawController;
use App\Http\Controllers\ExclusionController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupInvitationController;
use App\Http\Controllers\GroupMemberController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\WishlistItemController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::put('locale', LocaleController::class)->name('locale.update');
Route::put('appearance', AppearanceController::class)->name('appearance.update');

Route::get('invitations/{token}', [InvitationController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('invitations.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', '/groups')->name('dashboard');

    Route::post('invitations/{invitation}/accept', [InvitationController::class, 'accept'])->name('invitations.accept');
    Route::post('invitations/{invitation}/decline', [InvitationController::class, 'decline'])->name('invitations.decline');

    Route::post('assignments/{assignment}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('assignments.messages.store');

    Route::get('groups', [GroupController::class, 'index'])->name('groups.index');
    Route::post('groups', [GroupController::class, 'store'])->name('groups.store');

    Route::middleware('can:view,group')->scopeBindings()->group(function () {
        Route::get('groups/{group}', [GroupController::class, 'show'])->name('groups.show');
        Route::put('groups/{group}', [GroupController::class, 'update'])->name('groups.update');
        Route::delete('groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');

        Route::post('groups/{group}/invitations', [GroupInvitationController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('groups.invitations.store');
        Route::post('groups/{group}/invitations/{invitation}/resend', [GroupInvitationController::class, 'resend'])
            ->middleware('throttle:10,1')
            ->name('groups.invitations.resend');
        Route::delete('groups/{group}/invitations/{invitation}', [GroupInvitationController::class, 'destroy'])
            ->name('groups.invitations.destroy');

        Route::delete('groups/{group}/members/{membership}', [GroupMemberController::class, 'destroy'])->name('groups.members.destroy');
        Route::post('groups/{group}/leave', [GroupMemberController::class, 'leave'])->name('groups.leave');

        Route::post('groups/{group}/exclusions', [ExclusionController::class, 'store'])->name('groups.exclusions.store');
        Route::delete('groups/{group}/exclusions/{exclusion}', [ExclusionController::class, 'destroy'])->name('groups.exclusions.destroy');

        Route::post('groups/{group}/draw', [DrawController::class, 'store'])->name('groups.draw');
        Route::post('groups/{group}/reveal', [DrawController::class, 'reveal'])->name('groups.reveal');
        Route::get('groups/{group}/match', [MatchController::class, 'show'])->name('groups.match.show');

        Route::get('groups/{group}/wishlist', [WishlistController::class, 'show'])->name('groups.wishlist.show');
        Route::put('groups/{group}/wishlist/ready', [WishlistController::class, 'ready'])->name('groups.wishlist.ready');
        Route::post('groups/{group}/wishlist/items', [WishlistItemController::class, 'store'])->name('groups.wishlist.items.store');
        Route::put('groups/{group}/wishlist/items/{item}', [WishlistItemController::class, 'update'])->whereNumber('item')->name('groups.wishlist.items.update');
        Route::delete('groups/{group}/wishlist/items/{item}', [WishlistItemController::class, 'destroy'])->whereNumber('item')->name('groups.wishlist.items.destroy');
        Route::post('groups/{group}/wishlist/items/{item}/move', [WishlistItemController::class, 'move'])->whereNumber('item')->name('groups.wishlist.items.move');
    });
});

require __DIR__.'/settings.php';
