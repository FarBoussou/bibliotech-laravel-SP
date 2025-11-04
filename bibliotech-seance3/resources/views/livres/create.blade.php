<form action="{{ route('livres.store') }}" method="POST">
    @csrf
    <div class="container">
        <h1>Créer un Nouveau Livre</h1>

        @include('livres._form')

        <button type="submit" class="btn btn-primary">Ajouter le Livre</button>
        <a href="{{ route('livres.index') }}" class="btn btn-secondary">Retour à la Liste</a>
    </div>
</form>