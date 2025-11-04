<div class="form-group">
    <label for="title">Titre</label>
    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', isset($livre) ? $livre->title : '') }}" required>
</div>

<div class="form-group">
    <label for="author">Auteur</label>
    <input type="text" class="form-control" id="author" name="author" value="{{ old('author', isset($livre) ? $livre->author : '') }}" required>
</div>

<div class="form-group">
    <label for="category">Catégorie</label>
    <input type="text" class="form-control" id="category" name="category" value="{{ old('category', isset($livre) ? $livre->category : '') }}" required>
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', isset($livre) ? $livre->description : '') }}</textarea>
</div>

<div class="form-group">
    <label for="published_at">Date de publication</label>
    <input type="date" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', isset($livre) ? $livre->published_at->format('Y-m-d') : '') }}" required>
</div>

<button type="submit" class="btn btn-primary">{{ isset($livre) ? 'Modifier' : 'Créer' }} le livre</button>