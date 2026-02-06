@extends('layouts.app')

@section('title', 'Contact - ShopLaravel')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Bienvenue sur la Page Contact</h1>
    <p>Découvrez nos produits exceptionnels !</p>


    <form action="/ma-page-de-traitement" method="post">
        <ul>
            <li>
                <label for="name">Nom&nbsp;:</label>
                <input type="text" id="name" name="user_name" />
            </li>
            <li>
                <label for="mail">E-mail&nbsp;:</label>
                <input type="email" id="mail" name="user_mail" />
            </li>
            <li>
                <label for="msg">Message&nbsp;:</label>
                <textarea id="msg" name="user_message"></textarea>
            </li>
        </ul>
    </form>
@endsection