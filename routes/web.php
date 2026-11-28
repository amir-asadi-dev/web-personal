<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\ProductController;
use App\Http\controllers\CategoryController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/resome', function () {
    return view('resome');
});




