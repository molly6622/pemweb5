<?php

use App\Http\Controllers\MatkulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('matkul.index');
});

Route::resource('matkul', MatkulController::class);