<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // route parameter peut être 'livre' ou 'id' selon la route
        $livreId = $this->route('livre')?->id ?? $this->route('id') ?? null;

        return [
            'titre' => 'required|string|max:255',
            'auteur' => 'nullable|string|max:255',
            'resume' => 'nullable|string',
            'isbn' => "nullable|string|max:50|unique:livres,isbn,{$livreId}",
            'nb_pages' => 'nullable|integer|min:1',
            'annee' => 'nullable|integer',
            'disponible' => 'nullable|boolean',
            'categorie_id' => 'nullable|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'isbn.unique' => 'Un livre avec ce ISBN existe déjà.',
        ];
    }
}
