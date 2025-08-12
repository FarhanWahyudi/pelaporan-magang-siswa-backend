<?php

use App\Http\Controllers\MagangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/magang-doc', [MagangController::class, 'exportPdf']);