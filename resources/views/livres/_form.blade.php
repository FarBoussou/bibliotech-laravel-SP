@csrf

<div class="mb-3">
    <label class="form-label">Titre</label>
    <input type="text" name="titre" value="{{ old('titre', $livre->titre ?? '') }}" class="form-control @error('titre') is-invalid @enderror">
    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Auteur</label>
    <input type="text" name="auteur" value="{{ old('auteur', $livre->auteur ?? '') }}" class="form-control @error('auteur') is-invalid @enderror">
    @error('auteur') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Résumé</label>
    <textarea name="resume" class="form-control @error('resume') is-invalid @enderror" rows="4">{{ old('resume', $livre->resume ?? '') }}</textarea>
    @error('resume') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn', $livre->isbn ?? '') }}" class="form-control @error('isbn') is-invalid @enderror">
        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Pages</label>
        <input type="number" name="nb_pages" value="{{ old('nb_pages', $livre->nb_pages ?? '') }}" class="form-control @error('nb_pages') is-invalid @enderror">
        @error('nb_pages') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Année</label>
        <input type="number" name="annee" value="{{ old('annee', $livre->annee ?? '') }}" class="form-control @error('annee') is-invalid @enderror">
        @error('annee') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3 form-check">
    <input type="hidden" name="disponible" value="0">
    <input type="checkbox" name="disponible" value="1" class="form-check-input" id="disponible" {{ old('disponible', $livre->disponible ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="disponible">Disponible</label>
</div>

<button class="btn btn-primary" type="submit">{{ $submit ?? 'Enregistrer' }}</button>
<a href="{{ route('livres.index') }}" class="btn btn-link">Annuler</a>
