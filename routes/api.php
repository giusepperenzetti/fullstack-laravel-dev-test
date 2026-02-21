<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;

Route::post('/import', [ImportController::class, 'store']);
