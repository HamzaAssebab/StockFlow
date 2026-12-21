<?php

namespace App\Http\Controllers;

use App\Http\Requests\products\StoreProductRequest; // Importe la classe StoreProductRequest pour valider les données lors de la création d'un produit.
use App\Models\Category; // Importe le modèle Category pour récupérer les catégories.
use App\Models\Product; // Importe le modèle Product pour gérer les produits.
use App\Models\Supplier; // Importe le modèle Supplier pour récupérer les fournisseurs.
use Illuminate\Support\Facades\Storage; // Importe Storage pour gérer les images.
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Affiche la liste des produits.
    public function index()
    {
        // Récupère les produits avec leurs catégories et fournisseurs pour éviter les requêtes répétitives.
        $products = Product::with(['category', 'supplier'])
            ->orderBy('id', 'desc') // Trie les produits du plus récent au plus ancien.
            ->paginate(10); // Affiche au maximum 10 produits par page.

        // Transmet la liste des produits à la vue index.
        return view('products.index', compact('products'));
    }

    // Affiche le formulaire de création d'un produit.
    public function create()
    {
        // Récupère toutes les catégories disponibles.
        $categories = Category::orderBy('name')->get();

        // Récupère tous les fournisseurs disponibles.
        $suppliers = Supplier::orderBy('name')->get();

        // Transmet les catégories et fournisseurs au formulaire.
        return view('products.create', compact('categories', 'suppliers'));
    }

    // Enregistre un nouveau produit dans la base de données.
    public function store(StoreProductRequest $request)
    {
        // Récupère uniquement les données qui ont passé la validation.
        $data = $request->validated();

        // Vérifie si une image a été envoyée avec le formulaire.
        if ($request->hasFile('image')) {
            // Enregistre l'image dans storage/app/public/products et récupère son chemin.
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Crée le produit avec les données validées.
        Product::create($data);

        // Redirige vers la liste des produits avec un message de confirmation.
        return redirect()->route('products.index')
            ->with('success', 'Produit ajouté avec succès.');
    }

    // Affiche le formulaire de modification d'un produit.
    public function edit(Product $product)
    {
        // Récupère toutes les catégories disponibles.
        $categories = Category::orderBy('name')->get();

        // Récupère tous les fournisseurs disponibles.
        $suppliers = Supplier::orderBy('name')->get();

        // Transmet le produit, les catégories et les fournisseurs à la vue.
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    // Met à jour les informations d'un produit existant.
    public function update(StoreProductRequest $request, Product $product)
    {
        // Récupère uniquement les données validées.
        $data = $request->validated();

        // Vérifie si une nouvelle image a été envoyée.
        if ($request->hasFile('image')) {
            // Vérifie si le produit possède déjà une image.
            if ($product->image) {
                // Supprime l'ancienne image du stockage public.
                Storage::disk('public')->delete($product->image);
            }

            // Enregistre la nouvelle image et récupère son chemin.
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Met à jour le produit avec les nouvelles données.
        $product->update($data);

        // Redirige vers la liste avec un message de confirmation.
        return redirect()->route('products.index')
            ->with('success', 'Produit modifié avec succès.');
    }

    // Supprime logiquement un produit.
    public function destroy(Product $product)
    {
        // Vérifie si le produit est déjà utilisé dans une commande ou un mouvement de stock.
        if ($product->orders()->exists() || $product->stockMovements()->exists()) {
            // Empêche la suppression afin de préserver l'historique des opérations.
            return redirect()->route('products.index')
                ->with('warning', 'Impossible de supprimer ce produit : il est associé à des commandes ou à des mouvements de stock.');
        }

        // Supprime logiquement le produit grâce au trait SoftDeletes.
        $product->delete();

        // Redirige vers la liste avec un message de confirmation.
        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}
