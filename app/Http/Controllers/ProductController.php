<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('user')
            ->available()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('produits.index', ['products' => $products]);
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'type' => 'required|in:vente,achat,don',
            'price' => 'required|numeric|min:0|max:99999',
            'category' => 'nullable|string|max:100',
            'condition' => 'nullable|string|max:50'
        ], [
            'title.required' => 'Le titre est obligatoire',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères',
            'description.required' => 'La description est obligatoire',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères',
            'type.required' => 'Le type est obligatoire',
            'type.in' => 'Le type doit être vente, achat ou don',
            'price.required' => 'Le prix est obligatoire',
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            'price.max' => 'Le prix ne peut pas dépasser 99999€'
        ]);

        try {
            $product = Product::create([
                'user_id' => Auth::id(),
                'title' => strip_tags($request->input('title')),
                'description' => strip_tags($request->input('description')),
                'type' => $request->input('type'),
                'price' => (float) $request->input('price'),
                'category' => $request->input('category'),
                'condition' => $request->input('condition'),
                'image' => 'https://via.placeholder.com/300x200?text=' . urlencode($request->input('title')),
            ]);

            return redirect()->route('produits.index')->with('success', 'Produit ajouté avec succès!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'ajout du produit.')->withInput();
        }
    }
}