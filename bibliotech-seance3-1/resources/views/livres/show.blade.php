@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $livre->title }}</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Détails du Livre</h5>
            <p class="card-text"><strong>Auteur:</strong> {{ $livre->author }}</p>
            <p class="card-text"><strong>Catégorie:</strong> {{ $livre->category }}</p>
            <p class="card-text"><strong>Description:</strong> {{ $livre->description }}</p>
            <p class="card-text"><strong>Date de Publication:</strong> {{ $livre->publication_date }}</p>
        </div>
    </div>
    <a href="{{ route('livres.index') }}" class="btn btn-primary mt-3">Retour à la liste des livres</a>
</div>
@endsection