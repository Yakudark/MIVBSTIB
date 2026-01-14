<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PoolApiController;

Route::get('/sous-pools', [PoolApiController::class, 'getSousPools']);
Route::get('/sections', [PoolApiController::class, 'getSections']);
