<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Users\Index as UsersIndex;
use App\Models\User;
use App\Livewire\Issues\Index as IssuesIndex;
use App\Models\Issue;
use App\Livewire\Handovers\Index as HandoversIndex;
use App\Models\Handover;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Http\Controllers\IssuePhotoController;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('dashboard', DashboardIndex::class)->name('dashboard');

    Route::get('users', UsersIndex::class)
        ->middleware('can:viewAny,'.User::class)
        ->name('users.index');

    Route::get('issues', IssuesIndex::class)
        ->middleware('can:viewAny,'.Issue::class)
        ->name('issues.index');

    Route::get('issues/{issue}/photos/{photo}', IssuePhotoController::class)
        ->withTrashed()
        ->name('issues.photos.show');

    Route::get('handovers', HandoversIndex::class)
        ->middleware('can:viewAny,'.Handover::class)
        ->name('handovers.index');
});

require __DIR__.'/settings.php';
