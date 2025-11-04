@extends('layouts.app', ['title' => 'Ajouter un livre'])

@section('content')
<div class="container">
    <h1>Ajouter un livre</h1>

    <form action="{{ route('livres.store') }}" method="POST">
        @include('livres._form', ['submit' => 'Créer'])
    </form>
</div>
@endsection
