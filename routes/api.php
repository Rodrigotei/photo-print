<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;


Route::post('/webhook/paid', [OrderController::class, 'paid'])->name('webhook');