<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
   public function home() {
$url = route('product.show',['id' =>42]);
return "Voici l'url retournée : ". $url;
   }
//  return redirect()->route('product.show', ['product'=> '1'])




   public function about() {

    return "Description de la boutique";
} 
}