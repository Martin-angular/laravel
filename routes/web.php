<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Productresource;
use GuzzleHttp\Psr7\Query;

//Route ::get('/accueil', [PageController::class,'home'] ) ->name('home');





//Route::get('/ProductController.php', [ProductController::class, 'show'])->name('show');





//route resource
Route::resource('products', ProductController::class);


Route::get('/produits/{nombre}', [PageController::class, 'show'])->name('product.show');



Route::get('/home', [PageController::class, 'home'])->name('product.show');

Route::get('/categories/{category}', [CategoryController::class, 'show'])
  ->name('category.show');


Route::get('/categories', [CategoryController::class, 'index'])->name(name: "category.index");




Route::get('/accueil', function () {
  return view('home');
})->name("accueil");



Route::get('/', [PageController::class, 'home'])->name('home');



//ici on affiche tous les produits sur la page home/index
//Route::get('/produit', action: [ProductController::class, 'index'])->name('products.index');


Route::get('/contact', function () {
  return view('contact');
})->name("contact");

Route::get('/about', function () {
  return view('about');
})->name("about");


Route::get('/product/{id}', [PageController::class, 'show']);
return view('show');
