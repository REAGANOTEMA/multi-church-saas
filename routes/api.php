<?php

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/me', [ApiController::class, 'me'])->name('me');
    Route::get('/dashboard', [ApiController::class, 'dashboard'])->name('dashboard');
    Route::get('/members', [ApiController::class, 'members'])->name('members');
    Route::get('/sermons', [ApiController::class, 'sermons'])->name('sermons');
    Route::get('/events', [ApiController::class, 'events'])->name('events');
    Route::get('/giving', [ApiController::class, 'giving'])->name('giving');
    Route::post('/giving', [ApiController::class, 'storeGiving'])->name('giving.store');
});
