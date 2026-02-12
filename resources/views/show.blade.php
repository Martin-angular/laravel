@extends('layouts.app')

@section('title', 'Produits - ShopLaravel')


@section('content')

    <style>
        .btn.btn-warning {
            background: blue;
            padding: 7px;
            border-radius: 2%;
            color: white;
            font-size: 20px;
        }
    </style>

    <h1>Nom du produit : {{ $product['name']}}</h1>
    <p>Il y a {{ $product['stock'] }} en stock</p>
    <p>Disponibilité :{{ $product['stock'] }} </p>
    <p>Le prix est de {{ $product['price'] }} € </p>


    @if($product['stock'] > 40)

        <span style="color :green">En stock</span>
    @elseif($product['stock'] > 0)
        <span style="color :orange"><strong>limité</strong> </span>
    @else
        <span style="color :red">Rupture de stock</span>
    @endif

    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Modifier produit</a>




@endsection