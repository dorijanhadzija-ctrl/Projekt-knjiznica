<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnjigaController;

Route::get('/', function () {
    return redirect()->route('knjige.index');
});

Route::resource('knjige', KnjigaController::class);