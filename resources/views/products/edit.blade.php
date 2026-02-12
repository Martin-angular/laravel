@extends('layouts.app')

@section('title', 'Accueil - ShopLaravel')

@section('content')




    <h1 class="text-2xl font-bold mb-6">Selectionne le produit à modifier</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" class="max-w-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block font-medium mb-1">Modifier Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block font-medium mb-1">Modifier Description</label>
            <textarea name="description" id="description" class="w-full border rounded px-3 py-2"
                rows="3">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="price" class="block font-medium mb-1"> Modifier Prix</label>
            <input type="number" name="price" id="price" value="{{ old('number', $product->price) }}" step="0.01" min="0"
                class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="stock" class="block font-medium mb-1">Modifier Stock</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0"
                class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label for="category_id" class="block font-medium mb-1">Catégorie</label>
            <select name="category_id" id="category_id" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Sélectionner une catégorie --</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>


        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Modifier le produit
        </button>



    </form>

    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Etes vous sur ?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">
            Supprimer
        </button>





    </form>






@endsection