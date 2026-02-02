<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function show($nombre) {
       

        return ("Nombre de produit ".$nombre);
    }
    


}