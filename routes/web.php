<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use GuzzleHttp\Psr7\Query;

Route ::get('/accueil', [PageController::class,'home'] ) ->name('home');





// Route ::get('/ProductController.php', [ProductController::class,'show'] )->name('show');


// Route ::get('/PageController.php', [PageController::class,'about'] )->name('about');


//   Route ::get('/produits/{nombre}', [ProductController::class,'show'] )->name('product.show');
  Route ::get('/produits', [ProductController::class,'home'] )->name('product.show');



// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/hello', function () {
//     return ('Hello World');
// });




