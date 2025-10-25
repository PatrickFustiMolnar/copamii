<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\RidePassenger;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class RideController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Ride::with(['user', 'passengers'])->active();

        // Filtres
        if ($request->has('departure')) {
            $query->where('departure', 'like', "%{$request->departure}%");
        }

        if ($request->has('destination')) {
            $query->where('destination', 'like', "%{$request->destination}%");
        }

        if ($request->has('date')) {
            $query->byDate($request->date);
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $query->byPriceRange($request->min_price, $request->max_price);
        }

        if ($request->has('available_only') && $request->available_only) {
            $query->available();
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('departure', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        $rides = $query->orderBy('date', 'asc')->orderBy('time', 'asc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $rides,
            'message' => 'Trajets récupérés avec succès'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'departure' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'available_seats' => 'required|integer|min:1|max:8',
            'price' => 'required|numeric|min:0|max:999',
            'description' => 'nullable|string|max:1000'
        ]);

        $ride = Ride::create([
            'user_id' => Auth::id(),
            'departure' => $request->departure,
            'destination' => $request->destination,
            'departure_lat' => $this->getCoordinates($request->departure)['lat'],
            'departure_lng' => $this->getCoordinates($request->departure)['lng'],
            'destination_lat' => $this->getCoordinates($request->destination)['lat'],
            'destination_lng' => $this->getCoordinates($request->destination)['lng'],
            'date' => $request->date,
            'time' => $request->time,
            'available_seats' => $request->available_seats,
            'price' => $request->price,
            'description' => $request->description
        ]);

        return response()->json([
            'success' => true,
            'data' => $ride->load('user'),
            'message' => 'Trajet créé avec succès'
        ], 201);
    }

    public function show(Ride $ride): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $ride->load(['user', 'passengers.user']),
            'message' => 'Trajet récupéré avec succès'
        ]);
    }

    public function update(Request $request, Ride $ride): JsonResponse
    {
        // Vérifier que l'utilisateur est le propriétaire
        if ($ride->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        $request->validate([
            'departure' => 'sometimes|string|max:255',
            'destination' => 'sometimes|string|max:255',
            'date' => 'sometimes|date|after_or_equal:today',
            'time' => 'sometimes|date_format:H:i',
            'available_seats' => 'sometimes|integer|min:1|max:8',
            'price' => 'sometimes|numeric|min:0|max:999',
            'description' => 'nullable|string|max:1000',
            'status' => 'sometimes|in:active,completed,cancelled'
        ]);

        $ride->update($request->only([
            'departure', 'destination', 'date', 'time', 'available_seats', 'price', 'description', 'status'
        ]));

        return response()->json([
            'success' => true,
            'data' => $ride->load('user'),
            'message' => 'Trajet mis à jour avec succès'
        ]);
    }

    public function destroy(Ride $ride): JsonResponse
    {
        // Vérifier que l'utilisateur est le propriétaire
        if ($ride->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        $ride->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trajet supprimé avec succès'
        ]);
    }

    public function join(Request $request, Ride $ride): JsonResponse
    {
        $request->validate([
            'passenger_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20'
        ]);

        // Vérifier qu'il y a des places disponibles
        if ($ride->remaining_seats <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Ce trajet est complet'
            ], 400);
        }

        // Vérifier que l'utilisateur n'est pas déjà dans ce trajet
        $existingPassenger = RidePassenger::where('ride_id', $ride->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingPassenger) {
            return response()->json([
                'success' => false,
                'message' => 'Vous êtes déjà inscrit à ce trajet'
            ], 400);
        }

        $passenger = RidePassenger::create([
            'ride_id' => $ride->id,
            'user_id' => Auth::id(),
            'passenger_name' => $request->passenger_name,
            'phone' => $request->phone,
            'status' => 'confirmed'
        ]);

        return response()->json([
            'success' => true,
            'data' => $passenger,
            'message' => 'Vous avez rejoint le trajet avec succès'
        ]);
    }

    public function leave(Ride $ride): JsonResponse
    {
        $passenger = RidePassenger::where('ride_id', $ride->id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$passenger) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'êtes pas inscrit à ce trajet'
            ], 400);
        }

        $passenger->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vous avez quitté le trajet'
        ]);
    }

    private function getCoordinates($city)
    {
        // Coordonnées par défaut pour les villes de l'Île-de-France
        $coordinates = [
            'paris' => ['lat' => 48.8566, 'lng' => 2.3522],
            'versailles' => ['lat' => 48.8014, 'lng' => 2.1301],
            'orly' => ['lat' => 48.7233, 'lng' => 2.3794],
            'créteil' => ['lat' => 48.7904, 'lng' => 2.4556],
            'boulogne-billancourt' => ['lat' => 48.8355, 'lng' => 2.2413],
            'nanterre' => ['lat' => 48.8922, 'lng' => 2.2158],
            'saint-germain-en-laye' => ['lat' => 48.8978, 'lng' => 2.0931],
            'rambouillet' => ['lat' => 48.6434, 'lng' => 1.8293],
            'fontainebleau' => ['lat' => 48.4047, 'lng' => 2.7012]
        ];

        $cityKey = strtolower(trim($city));
        return $coordinates[$cityKey] ?? ['lat' => 48.8566, 'lng' => 2.3522]; // Paris par défaut
    }
}