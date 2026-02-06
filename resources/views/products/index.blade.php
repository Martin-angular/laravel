@extends('layouts.app')

@section('title', 'Produits - ShopLaravel')

@section('content')


  
        
   
        
    @forelse ($products as $item)


        <ul>

            <li>{{ $item['name'] }} </li>
            <li>{{ $item['prix'] }} </li>
            <li>{{ $item['id'] }} </li>

        </ul>

 @empty
<p>Vide</p>


    @endforelse

@endsection