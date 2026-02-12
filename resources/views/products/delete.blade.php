@extends('layouts.app')

@section('title', 'Produits - ShopLaravel')


@section('content')






    <h1 class="text-2xl font-bold mb-6">Nouveau produit</h1>

    <form action="{{ route('products.destroy', $product) }}" method="POST" class="max-w-lg">
        @csrf
        @method('DELETE')



        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Supprimer le produit 
        </button>
    </form>
@endsection