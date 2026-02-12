<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductControllersave extends Controller
{
    public function index()
    {
        // Récupérer tous les produits depuis la base de données
        $products = Product::all();
        
        // Passer les produits à la vue
        return view('products.index', compact('products'));
        
        // Alternative avec la syntaxe tableau :
        // return view('products.index', ['products' => $products]);
    }
}