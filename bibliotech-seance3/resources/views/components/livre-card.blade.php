<div class="livre-card">
    <div class="card">
        <img src="{{ $livre->image_url }}" class="card-img-top" alt="{{ $livre->titre }}">
        <div class="card-body">
            <h5 class="card-title">{{ $livre->titre }}</h5>
            <p class="card-text">{{ $livre->description }}</p>
            <a href="{{ route('livres.show', $livre->id) }}" class="btn btn-primary">Voir Détails</a>
        </div>
    </div>
</div>