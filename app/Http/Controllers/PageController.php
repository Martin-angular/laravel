<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(){
        $products = [
            'name' => 'Casquette',
            'nombre' => 35,
            'Etat' => true,
        ];
        
        return view('show', [
            'product' => $products,
            
        ]);
    }
   

public function home()
{
    return view('home');
}








   
//    public function about(){   

//       return "Voici une description";

//    }

//   public function home() {
 

    
//   return redirect()->route('product.show', ['nombre'=>18]);



// }

//   public function home() {
 

    
//   return view('vue1');



// }


}

