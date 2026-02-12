<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($id)
    {
        // $products = [
        //     'id' => $id,
        //     'name' => 'Casquette',
        //     'nombre' => 35,
        //     'Etat' => true,
        // ];
        $product = Product::find($id);

        return view('show', compact('product'));
    }




    public function home()
    {
        return view('home');
    }


}
