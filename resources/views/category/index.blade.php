@extends('layouts.app')

@section('title', 'Produits - ShopLaravel')


@section('content')


    <div class="cards-container">
        @forelse ($categories as $category)
            <ul>
                <div class="card p-3 mb-3">

                    <button>
                        <li><strong> Catégorie : {{ $category->name }}</strong></li>
                    </button>
                    <li>{{ $category->description }}</li>



                    <a href="{{ route('category.show', $category) }}"
                        style="background:rgb(68, 148, 194); color:white; padding:5px 10px; display:inline-block; margin-top:5px;">
                        Voir les produits associés
                    </a>
                </div>
            </ul>
        @empty
            <p>Aucune catégorie disponible.</p>
        @endforelse
    </div>







@endsection