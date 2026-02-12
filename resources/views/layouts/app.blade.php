<!DOCTYPE html>
<html lang="fr">
<style>
    /* Reset basique */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background-color: #f5f5f5;
        color: #333;
        line-height: 1.6;
    }

    .container {
        width: 90%;
        max-width: 1100px;
        margin: auto;
    }

    /* Header & Navigation */
    header {
        background: #ffffff;
        border-bottom: 1px solid #ddd;
    }

    nav {
        padding: 15px 0;
    }

    .logo a {
        font-size: 22px;
        font-weight: bold;
        color: #333;
        text-decoration: none;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    nav .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-links a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-links a:hover {
        color: #000;
    }

    /* Main */
    main {
        padding: 40px 0;
        min-height: 60vh;
    }

    /* Footer */
    footer {
        background: #ffffff;
        border-top: 1px solid #ddd;
        padding: 20px 0;
        text-align: center;
        font-size: 14px;
        color: #777;
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ShopLaravel')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <header class="bg-blue-600 text-white p-4">
        <nav class="container mx-auto">
            <a href="{{ route('home') }}" class="font-bold text-xl">ShopLaravel</a>
            <a href="{{ route('products.index') }}" class="ml-4">Produits</a>
            <a href="{{ route('about') }}" class="ml-4">À propos</a>
            <a href="{{ route(name: 'contact') }}" class="ml-4">contact</a>
            <a href="{{ route(name: 'products.create') }}" class="ml-4">Ajouter produit</a>



        </nav>
    </header>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <main class="container mx-auto py-8">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white p-4 mt-8">
        <div class="container mx-auto text-center">
            &copy; {{ date('Y') }} ShopLaravel - Tous droits réservés
        </div>
    </footer>
</body>