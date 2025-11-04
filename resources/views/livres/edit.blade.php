@extends('layouts.app', ['title' => 'Modifier le livre'])

@section('content')
<div class="container">
    <h1>Modifier le livre</h1>

    <form action="{{ route('livres.update', $livre) }}" method="POST">
        @method('PUT')
        @include('livres._form', ['submit' => 'Mettre à jour'])
    </form>
</div>
@endsection
