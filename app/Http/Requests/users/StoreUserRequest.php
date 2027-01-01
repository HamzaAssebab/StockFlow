<?php

namespace App\Http\Requests\users;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request (create and edit).
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:2', 'max:50'],
            'last_name'  => ['required', 'string', 'min:2', 'max:50'],
            'birth_date' => ['required', 'date', 'before:today'],
            'sex'        => ['required', 'string', 'in:m,f'],
            'email'      => ['required', 'string', 'email', 'min:5', 'max:255', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'phone'      => ['required', 'string', 'digits:10', Rule::unique('users', 'phone')->ignore($this->route('user'))],
            'role'       => ['required', Rule::enum(UserRole::class)],
            'is_active'  => ['required', 'boolean'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Prénom
            'first_name.required' => 'Le prénom est obligatoire.',
            'first_name.string'   => 'Le prénom doit être une chaîne de caractères.',
            'first_name.min'      => 'Le prénom doit contenir au moins 2 caractères.',
            'first_name.max'      => 'Le prénom ne peut pas dépasser 50 caractères.',

            // Nom
            'last_name.required'  => 'Le nom est obligatoire.',
            'last_name.string'    => 'Le nom doit être une chaîne de caractères.',
            'last_name.min'       => 'Le nom doit contenir au moins 2 caractères.',
            'last_name.max'       => 'Le nom ne peut pas dépasser 50 caractères.',

            // Date de naissance
            'birth_date.required' => 'La date de naissance est obligatoire.',
            'birth_date.date'     => 'La date de naissance n\'est pas valide.',
            'birth_date.before'   => 'La date de naissance doit être antérieure à aujourd\'hui.',

            // Sexe
            'sex.required'        => 'Veuillez indiquer le sexe.',
            'sex.string'          => 'Le format du sexe est invalide.',
            'sex.in'              => 'Le sexe doit être (Homme) ou (Femme).',

            // Email
            'email.required'      => 'L\'adresse e-mail est obligatoire.',
            'email.string'        => 'L\'adresse e-mail doit être une chaîne de caractères.',
            'email.email'         => 'Veuillez fournir une adresse e-mail valide.',
            'email.min'           => 'L\'adresse e-mail doit contenir au moins 5 caractères.',
            'email.max'           => 'L\'adresse e-mail ne peut pas dépasser 255 caractères.',
            'email.unique'        => 'Cette adresse e-mail est déjà utilisée.',

            // Téléphone
            'phone.required'      => 'Le numéro de téléphone est obligatoire.',
            'phone.string'        => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.digits'        => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
            'phone.unique'        => 'Ce numéro de téléphone est déjà utilisé.',

            // Rôle
            'role.required'       => 'Veuillez choisir un rôle.',
            'role.enum'           => 'Le rôle choisi est invalide.',

            // Statut du compte
            'is_active.required'  => 'Veuillez indiquer le statut du compte.',
            'is_active.boolean'   => 'Le statut du compte est invalide.',
        ];
    }
}
