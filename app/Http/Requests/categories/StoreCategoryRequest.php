<?php

namespace App\Http\Requests\categories;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Importe la classe Rule pour définir des règles de validation personnalisées.

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; //autorise la requête; les permissions sont gérées séparément
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array //définit les règles appliquées aux champs du formulaire de création d'une catégorie
    {
        return [
            //Retourne l'ensemble des règles de validation
            'name' => [ // Définit les règles concernant le nom de la catégorie.
                'required', // Le nom est obligatoire.
                'string', // Le nom doit être une chaîne de caractères.
                'max:255', // Le nom ne doit pas dépasser 255 caractères.
                Rule::unique('categories', 'name')->ignore($this->route('category')), // Le nom doit être unique, sauf pour la catégorie actuellement modifiée.
            ], // Termine les règles du champ name.

            'description' => [ // Définit les règles concernant la description.
                'nullable', // La description peut être vide.
                'string', // Si elle est renseignée, elle doit être du texte.
            ], // Termine les règles du champ description.

            'image' => [ // Définit les règles concernant l'image de la catégorie.
                'nullable', // L'image est facultative.
                'image', // Le fichier doit être une image valide.
                'mimes:jpg,jpeg,png,webp', // Autorise uniquement les formats JPG, JPEG, PNG et WEBP.
                'max:2048', // Limite la taille de l'image à 2048 Ko, soit environ 2 Mo.
            ], // Termine les règles du champ image.

        ];
    }

    public function messages(): array //définit les messages d'erreur personnalisés pour chaque règle de validation
    {
        return [
            'name.required' => 'Le nom de la catégorie est obligatoire.', // Message si le nom est manquant.
            'name.string' => 'Le nom de la catégorie doit être une chaîne de caractères.', // Message si le nom n'est pas une chaîne.
            'name.max' => 'Le nom de la catégorie ne doit pas dépasser 255 caractères.', // Message si le nom dépasse 255 caractères.
            'name.unique' => 'Ce nom de catégorie est déjà utilisé.', // Message si le nom n'est pas unique.

            'description.string' => 'La description doit être une chaîne de caractères.', // Message si la description n'est pas une chaîne.

            'image.image' => "Le fichier doit être une image valide.", // Message si le fichier n'est pas une image.
            'image.mimes' => "L'image doit être au format JPG, JPEG, PNG ou WEBP.", // Message si le format de l'image n'est pas autorisé.
            'image.max' => "L'image ne doit pas dépasser 2 Mo.", // Message si l'image dépasse 2 Mo ou est trop volumineuse.
        ];
    }
}
