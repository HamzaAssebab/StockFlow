<?php

namespace App\Http\Requests\products;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             // La référence est obligatoire, textuelle et unique dans la table products.
            // Lors d'une modification, on ignore le produit actuellement modifié.
            'reference' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'reference')->ignore($this->route('product')),
            ],

            // Le nom du produit est obligatoire et limité à 255 caractères.
            'name' => ['required', 'string', 'max:255'],

            // La catégorie est obligatoire et doit exister dans la table categories.
            'category_id' => ['required', 'exists:categories,id'],

            // Le fournisseur est facultatif, mais doit exister s'il est renseigné.
            'supplier_id' => ['nullable', 'exists:suppliers,id'],

            // La description est facultative et doit être une chaîne de caractères.
            'description' => ['nullable', 'string'],

            // L'image est facultative et doit respecter les formats et la taille autorisés.
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Le prix de base est obligatoire et doit être un nombre positif ou nul.
            'base_price' => ['required', 'numeric', 'min:0'],

            // La quantité est facultative et doit être un entier positif ou nul.
            'quantity' => ['nullable', 'integer', 'min:0'],

            // Le seuil minimum est facultatif et doit être un entier positif ou nul.
            'min_threshold' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'reference.required' => 'La référence est obligatoire.',
            'reference.string' => 'La référence doit être une chaîne de caractères.',
            'reference.max' => 'La référence ne peut pas dépasser 255 caractères.',
            'reference.unique' => 'Cette référence est déjà utilisée.',

            'name.required' => 'Le nom du produit est obligatoire.',
            'name.string' => 'Le nom du produit doit être une chaîne de caractères.',
            'name.max' => 'Le nom du produit ne peut pas dépasser 255 caractères.',

            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée est invalide.',

            'supplier_id.exists' => 'Le fournisseur sélectionné est invalide.',

            'description.string' => 'La description doit être une chaîne de caractères.',

            'image.image' => "Le fichier doit être une image.",
            'image.mimes' => "L'image doit être au format jpg, jpeg, png ou webp.",
            'image.max' => "L'image ne peut pas dépasser 2 Mo.",

            'base_price.required' => "Le prix de base est obligatoire.",
            'base_price.numeric' => "Le prix de base doit être un nombre.",
            'base_price.min' => "Le prix de base ne peut pas être négatif.",

            'quantity.integer' => "La quantité doit être un entier.",
            'quantity.min' => "La quantité ne peut pas être négative.",

            'min_threshold.integer' => "Le seuil minimum doit être un entier.",
            'min_threshold.min' => "Le seuil minimum ne peut pas être négatif.",
        ];
    }
}
