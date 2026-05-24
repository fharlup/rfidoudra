<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/', [AttendanceController::class, 'kiosk'])->name('kiosk');

Route::post('/tap', [AttendanceController::class, 'handleTap'])->name('kiosk.tap');