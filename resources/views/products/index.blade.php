@extends('layouts.app')

@section('title', 'Produits - ShopLaravel')

@section('content')


    <style>
        /* Container général */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 30px;
        }

        /* Supprime le style des UL */
        .cards-container ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        /* Card */
        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* Effet hover */
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        /* Texte produit */
        .card li {
            list-style: none;
            font-size: 15px;
            color: #444;
        }

        /* Nom produit */
        .card li:first-child {
            font-size: 18px;
            font-weight: bold;
            color: #222;
        }

        /* Prix */
        .card li:nth-child(2) {
            font-size: 16px;
            color: #2e7d32;
            font-weight: 600;
        }

        /* Bouton voir article */
        .card a {
            margin-top: 10px;
            text-align: center;
            padding: 8px 12px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            transition: opacity 0.2s ease;
        }

        .card a:hover {
            opacity: 0.85;
        }

        /* Bouton créer article */
        a[href*="products.create"] {
            display: inline-block;
            margin: 20px 30px;
            padding: 10px 18px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }

        a[href*="products.create"]:hover {
            opacity: 0.85;
        }

        #creer {
            display: inline-block;
            margin: 20px 30px;
            padding: 10px 18px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }
    </style>

    <div class="cards-container">
        @forelse ($products as $item)


            <ul>
                <div class="card">

                    <li>{{ $item->name }}</a> </li>
                    <li>{{ $item->price }} € </li>
                    <li>{{  $item->category->name ?? 'Catégorie manquante'}}</li>
                    <li>Disponible : {{ $item->stock }} </li>
                    <a href="{{route('product.show', $item) }}" style="background:rgb(68, 148, 194)">Voir article
                    </a>

                </div>
            </ul>

        @empty



        @endforelse

    </div>

    <a href="{{route('products.create', $item) }}" style="background:rgb(163, 34, 77)" id="creer">Creer article </a>
    <a href="{{route('category.index', $item) }}" style="background:rgb(56, 11, 26)" id="creer">Voir categories </a>

@endsection