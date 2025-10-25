<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Service::with('user')->available();

        // Filtres
        if ($request->has('type')) {
            $query->byType($request->type);
        }

        if ($request->has('role')) {
            $query->byRole($request->role);
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $query->byPriceRange($request->min_price, $request->max_price);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $services = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $services,
            'message' => 'Services récupérés avec succès'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0|max:9999',
            'type' => 'required|in:cours,pitch,mentoring,traduction,autre',
            'role' => 'required|in:client,prestataire',
            'location' => 'nullable|string|max:255'
        ]);

        $service = Service::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'type' => $request->type,
            'role' => $request->role,
            'location' => $request->location
        ]);

        return response()->json([
            'success' => true,
            'data' => $service->load('user'),
            'message' => 'Service créé avec succès'
        ], 201);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $service->load('user'),
            'message' => 'Service récupéré avec succès'
        ]);
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        // Vérifier que l'utilisateur est le propriétaire
        if ($service->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:1000',
            'price' => 'sometimes|numeric|min:0|max:9999',
            'type' => 'sometimes|in:cours,pitch,mentoring,traduction,autre',
            'role' => 'sometimes|in:client,prestataire',
            'location' => 'nullable|string|max:255',
            'is_available' => 'sometimes|boolean'
        ]);

        $service->update($request->only([
            'name', 'description', 'price', 'type', 'role', 'location', 'is_available'
        ]));

        return response()->json([
            'success' => true,
            'data' => $service->load('user'),
            'message' => 'Service mis à jour avec succès'
        ]);
    }

    public function destroy(Service $service): JsonResponse
    {
        // Vérifier que l'utilisateur est le propriétaire
        if ($service->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service supprimé avec succès'
        ]);
    }
}