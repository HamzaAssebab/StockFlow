<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateUser($request);

        return DB::transaction(function () use ($data) {
            $user = User::create($data);
            $password = Str::password(length: 8, symbols: false);
            // Le mot de passe n'est pas dans $fillable : on l'affecte directement
            $user->password = $password;
            $user->save();

            $credentials = [
                'email' => $user->email,
                'password' => $password,
            ];

            return redirect()
                ->route('users.create')
                ->with('success', "L'utilisateur a été ajouté avec succès")
                ->with('employee-credentials', $credentials);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->loadCount(['orders', 'stockMovements', 'resolvedAlerts']);

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $user->update($this->validateUser($request, $user));

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Validate the user form (create and edit).
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:50'],
            'last_name'  => ['required', 'string', 'min:2', 'max:50'],
            'birth_date' => ['required', 'date', 'before:today'],
            'sex'        => ['required', 'string', 'in:m,f'],
            'email'      => ['required', 'string', 'email', 'min:5', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'phone'      => ['required', 'string', 'digits:10', Rule::unique('users', 'phone')->ignore($user)],
            'role'       => ['required', Rule::enum(UserRole::class)],
            'is_active'  => ['required', 'boolean'],
        ], [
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
        ]);
    }
}
