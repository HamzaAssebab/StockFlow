<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\categories\StoreCategoryRequest;
use App\Models\Category;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Affiche la liste de toutes les catégories.
        $categories = Category::orderBy('id', 'desc')->get(); // Récupère les catégories de la plus récente à la plus ancienne.

        return view('categories.index', compact('categories')); // Transmet les catégories à la vue index.
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Affiche le formulaire de création d'une nouvelle catégorie.
        return view('categories.create'); // Retourne la vue pour créer une catégorie.
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request) //Reçoit et valide les données du formulaire de création.
    {
        $data = $request->validated(); // Récupère uniquement les données qui ont passé la validation.

        if ($request->hasFile('image')) { // Vérifie si une image a été envoyée avec le formulaire.
            $data['image'] = $request->file('image')->store('categories', 'public'); // Enregistre l'image dans storage/app/public/categories.
        } // Termine la vérification de l'image.

        Category::create($data); // Crée une nouvelle catégorie avec les données validées.

        return redirect()->route('categories.index')->with('success', 'Catégorie ajoutée avec succès.'); // Redirige vers la liste avec un message de confirmation.
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('categories.show', compact('category')); // Affiche les détails d'une catégorie spécifique.
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category')); // transmet la catégorie à la vue de modification.
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCategoryRequest $request, Category $category) //reçoit et valide les données de modification d'une catégorie
    {
        $data = $request->validated(); // Récupère uniquement les données validées.

        if ($request->hasFile('image')) { // Vérifie si une nouvelle image a été envoyée.
            if ($category->image) { // Vérifie si la catégorie possède déjà une image.
                Storage::disk('public')->delete($category->image); // Supprime l'ancienne image du stockage public.
            } // Termine la vérification de l'ancienne image.

            $data['image'] = $request->file('image')->store('categories', 'public'); // Enregistre la nouvelle image et récupère son chemin.
        } // Termine le traitement de l'image.

        $category->update($data); // Met à jour la catégorie avec les nouvelles données.

        return redirect()->route('categories.index')->with('success', 'Catégorie modifiée avec succès.'); // Redirige vers la liste avec un message de confirmation.
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category) //récupère la catégorie qui doit être suprimée
    {
        if ($category->products()->exists()) { // Vérifie si des produits sont encore associés à cette catégorie.
            return redirect()->route('categories.index')->with('warning', 'Impossible de supprimer cette catégorie : elle contient des produits.'); // Empêche la suppression et informe l'utilisateur.
        } // Termine la vérification des produits associés.

        if ($category->image) { // Vérifie si la catégorie possède une image.
            Storage::disk('public')->delete($category->image); // Supprime l'image associée à la catégorie.
        } // Termine le traitement de l'image.

        $category->delete(); // Supprime logiquement la catégorie grâce au SoftDeletes du modèle.

        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée avec succès.'); // Redirige vers la liste avec un message de confirmation.
    }
}
