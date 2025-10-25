<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('user')->available();

        // Filtres
        if ($request->has('type')) {
            $query->byType($request->type);
        }

        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $query->byPriceRange($request->min_price, $request->max_price);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Produits récupérés avec succès'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0|max:99999',
            'type' => 'required|in:vente,achat,don',
            'category' => 'nullable|string|max:100',
            'condition' => 'nullable|string|max:50'
        ]);

        $product = Product::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'type' => $request->type,
            'category' => $request->category,
            'condition' => $request->condition,
            'image' => $request->image ?? 'https://via.placeholder.com/300x200?text=' . urlencode($request->title)
        ]);

        return response()->json([
            'success' => true,
            'data' => $product->load('user'),
            'message' => 'Produit créé avec succès'
        ], 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $product->load('user'),
            'message' => 'Produit récupéré avec succès'
        ]);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        // Vérifier que l'utilisateur est le propriétaire
        if ($product->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:1000',
            'price' => 'sometimes|numeric|min:0|max:99999',
            'type' => 'sometimes|in:vente,achat,don',
            'category' => 'nullable|string|max:100',
            'condition' => 'nullable|string|max:50',
            'is_available' => 'sometimes|boolean'
        ]);

        $product->update($request->only([
            'title', 'description', 'price', 'type', 'category', 'condition', 'is_available'
        ]));

        return response()->json([
            'success' => true,
            'data' => $product->load('user'),
            'message' => 'Produit mis à jour avec succès'
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        // Vérifier que l'utilisateur est le propriétaire
        if ($product->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produit supprimé avec succès'
        ]);
    }
}