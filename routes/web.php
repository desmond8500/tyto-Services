<?php

use App\Http\Controllers\DevisController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::post('/devis', DevisController::class)->middleware('throttle:5,1');
