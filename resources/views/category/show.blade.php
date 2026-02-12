@extends('layouts.app')

@section('content')

    <h1>{{ $category->name }}</h1>
    <p>{{ $category->description }}</p>

    <hr>

    <h2>Produits de cette catégorie</h2>
  
    @forelse($products as $product)
        <div class="card mb-3 p-3">
            <h4>{{ $product->name }}</h4>
            <p>{{ $product->description }}</p>
            <p><strong>Prix :</strong> {{ $product->price }} €</p>
        </div>
    @empty
        <p>Aucun produit dans cette catégorie.</p>
    @endforelse



@endsection