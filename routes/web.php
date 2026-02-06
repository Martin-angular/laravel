<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use GuzzleHttp\Psr7\Query;

//Route ::get('/accueil', [PageController::class,'home'] ) ->name('home');





Route::get('/ProductController.php', [ProductController::class, 'show'])->name('show');


//Route ::get('/apropos', [PageController::class,'about'] )->name('about');

//  Route ::get('/produits/{nombre}', [ProductController::class,'show'] )->name('product.show');



//Route ::get('/home', [PageController::class,'home'] )->name('product.show');


//partie 2 exo 1
// Route::get('/accueil', function () {
//     return view('vue1');
// });
//Route ::get('/home', [PageController::class,'home'] );



Route::get('/accueil', function () {
  return view('home');
})->name("accueil");

//Route::get('/index', [ProductController::class, 'index']);

Route::get('/', [PageController::class, 'home'])->name('home');




Route::get('/produit', action: [ProductController::class, 'index'])->name('products.index');




// Route::get('/index',  function () {
//     return view('/products.index');
// })->name('products.index');


Route::get('/contact', function () {
  return view('contact');
})->name("contact");

Route::get('/about', function () {
  return view('about');
})->name("about");


// Route::get('/product', [PageController::class, 'show']);
// return view('show');


//Route::get('product', [ProductController::class, 'index'])->name('products');


// Route::get('/hello', function () {
//     return ('Hello World');
// });
