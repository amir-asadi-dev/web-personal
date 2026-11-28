<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\ProductController;
use App\Http\controllers\CategoryController;
<<<<<<< HEAD
Route::get('/', function () {
    return view('welcome');
});

Route::get('/resome', function () {
=======
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
>>>>>>> c00e06b (end_page)
    return view('resome');
});




