<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue à BiblioTech</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @extends('layouts.app')

    @section('content')
        <div class="container">
            <h1>Bienvenue à BiblioTech</h1>
            <p>Votre application de gestion de bibliothèque moderne.</p>
            <p>Explorez notre catalogue de livres, gérez vos emprunts et découvrez de nouvelles lectures.</p>
            <a href="{{ route('livres.index') }}" class="btn btn-primary">Voir les livres</a>
        </div>
    @endsection
</body>
</html>