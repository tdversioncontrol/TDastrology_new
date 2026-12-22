<?php

use App\Http\Controllers\InstallationLicenseController;
use Illuminate\Support\Facades\Route;

Route::get('/install/license', [InstallationLicenseController::class, 'show'])->name('install.license');
Route::post('/install/license', [InstallationLicenseController::class, 'activate'])->middleware('throttle:10,1')->name('install.license.activate');
