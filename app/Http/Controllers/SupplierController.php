<?php

namespace App\Http\Controllers;

use App\Http\Requests\suppliers\StoreSupplierRequest;
use App\Models\Supplier;
// use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Supplier::orderBy('id', "desc")->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('suppliers.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()->route('suppliers.index')
            ->with('success', 'Fournisseur ajouté avec succès.');
    }    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
   
    public function update(StoreSupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return redirect()->route('suppliers.index')
            ->with('success', 'Fournisseur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }

    public function trashed()
{
    $suppliers = Supplier::onlyTrashed()
        ->withCount('orders')
        ->orderBy('name')
        ->get();

    return view('suppliers.trashed', compact('suppliers'));
}

public function restore(Supplier $supplier)
{
    $supplier->restore();

    return redirect()->route('suppliers.index')
        ->with('success', 'Fournisseur restauré avec succès.');
}

public function forceDelete(Supplier $supplier)
{
    // La table orders bloque la suppression si des commandes existent
    if ($supplier->orders()->exists()) {
        return redirect()->route('suppliers.trashed')
            ->with('error', 'Impossible de supprimer définitivement ce fournisseur : il a des commandes.');
    }

    $supplier->forceDelete();

    return redirect()->route('suppliers.trashed')
        ->with('success', 'Fournisseur supprimé définitivement.');
}
}
