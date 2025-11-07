<?php

use App\Http\Controllers\NetworkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NetworkController::class, 'Dashboard'])->name('dashboard');
Route::get('/devices', [NetworkController::class, 'index'])->name('devices.index');
Route::get('/monitor/{device}', [NetworkController::class, 'monitor'])->name('devices.monitor');
