<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\users\StoreUserRequest;
use App\Http\Requests\users\UpdateUserRequest;
use App\Http\Requests\users\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('id', 'desc')->paginate(10);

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
    public function store(StoreUserRequest $request)
    {
        $password = Str::password(length: 8, symbols: false);

        // role, is_active and password are not mass assignable: they never come from the form
        $user = User::create($request->validated());
        $user->password = $password;
        $user->save();

        return redirect()
            ->route('users.create')
            ->with('success', "L'utilisateur a été ajouté avec succès.")
            ->with('employee-credentials', [
                'email' => $user->email,
                'password' => $password,
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $roles = UserRole::cases();

        return view('users.show', compact('user', 'roles'));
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
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', "L'utilisateur a été modifié avec succès.");
    }

    /**
     * Update the role of the specified user.
     */
    public function updateRole(UpdateUserRoleRequest $request, User $user)
    {
        $user->role = $request->validated('role');
        $user->save();

        return redirect()
            ->route('users.show', $user)
            ->with('success', "Le rôle de l'utilisateur a été modifié avec succès.");
    }

    /**
     * Activate or deactivate the specified user.
     */
    public function toggleStatus(User $user)
    {
        $user->is_active = ! $user->is_active;
        $user->save();

        $message = $user->is_active
            ? "L'utilisateur a été activé avec succès."
            : "L'utilisateur a été désactivé avec succès.";

        return redirect()
            ->route('users.show', $user)
            ->with('success', $message);
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "L'utilisateur a été supprimé avec succès.");
    }

    /**
     * Display a listing of the soft deleted users.
     */
    public function trashed()
    {
        $users = User::onlyTrashed()
            ->withExists(['orders', 'stockMovements'])
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('users.trashed', compact('users'));
    }

    /**
     * Restore a soft deleted user.
     */
    public function restore(User $user)
    {
        $user->restore();

        return redirect()
            ->route('users.trashed')
            ->with('success', "L'utilisateur a été restauré avec succès.");
    }

    /**
     * Permanently delete a soft deleted user.
     */
    public function forceDelete(User $user)
    {
        // Only a user who is already in the deleted list can be removed forever
        abort_unless($user->trashed(), 404);

        // The orders and stock_movements tables block the deletion of a linked user
        if ($user->orders()->exists() || $user->stockMovements()->exists()) {
            return redirect()
                ->route('users.trashed')
                ->with('failure', "Impossible de supprimer définitivement cet utilisateur : il est lié à des commandes ou à des mouvements de stock.");
        }

        $user->forceDelete();

        return redirect()
            ->route('users.trashed')
            ->with('success', "L'utilisateur a été supprimé définitivement.");
    }
}
