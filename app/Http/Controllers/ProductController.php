<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    // public function show($nombre) {


    //     return ("Nombre de produit ".$nombre);
    // }

    public function index()
    {
        $products = [
            [
                'name' => 'Casquette',
                'prix' => 84,
                'id' => 0,

            ],
            [
                'name' => 'bonnet',
                'prix' => 960,
                'id' => 1,

            ],
            [
                'name' => 'Assiettes',
                'prix' => 45,
                'id' => 2,

            ],
            [
                'name' => 'Cheval',
                'prix' => 2,
                'id' => 3,

            ],
            [
                'name' => 'De la pow',
                'prix' => 8648,
                'id' => 4,

            ],


        ];
        return view('products.index', compact('products'));
    }
}
