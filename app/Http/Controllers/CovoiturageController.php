<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\RidePassenger;
use App\Services\GeolocationService;
use Illuminate\Support\Facades\Auth;

class CovoiturageController extends Controller
{
    public function index()
    {
        $rides = Ride::with(['user', 'passengers.user'])
            ->active()
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();

        return view('covoiturage.index', ['rides' => $rides]);
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'departure' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'available_seats' => 'required|integer|min:1|max:8',
            'price' => 'required|numeric|min:0|max:999',
            'description' => 'nullable|string|max:1000'
        ], [
            'departure.required' => 'Le lieu de départ est obligatoire',
            'departure.max' => 'Le lieu de départ ne peut pas dépasser 255 caractères',
            'destination.required' => 'Le lieu de destination est obligatoire',
            'destination.max' => 'Le lieu de destination ne peut pas dépasser 255 caractères',
            'date.required' => 'La date est obligatoire',
            'date.date' => 'La date doit être valide',
            'date.after_or_equal' => 'La date ne peut pas être dans le passé',
            'time.required' => 'L\'heure est obligatoire',
            'time.date_format' => 'Le format de l\'heure doit être HH:MM',
            'available_seats.required' => 'Le nombre de places est obligatoire',
            'available_seats.integer' => 'Le nombre de places doit être un nombre entier',
            'available_seats.min' => 'Il faut au moins 1 place',
            'available_seats.max' => 'Maximum 8 places autorisées',
            'price.required' => 'Le prix est obligatoire',
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            'price.max' => 'Le prix ne peut pas dépasser 999€'
        ]);

        try {
            $geolocationService = new GeolocationService();
            
            // Obtenir les coordonnées du départ
            $departureCoords = $geolocationService->getCoordinates($request->input('departure'));
            $destinationCoords = $geolocationService->getCoordinates($request->input('destination'));
            
            $ride = Ride::create([
                'user_id' => Auth::id(),
                'departure' => strip_tags($request->input('departure')),
                'destination' => strip_tags($request->input('destination')),
                'departure_lat' => $departureCoords['lat'],
                'departure_lng' => $departureCoords['lng'],
                'destination_lat' => $destinationCoords['lat'],
                'destination_lng' => $destinationCoords['lng'],
                'date' => $request->input('date'),
                'time' => $request->input('time'),
                'available_seats' => (int) $request->input('available_seats'),
                'price' => (float) $request->input('price'),
                'description' => strip_tags($request->input('description'))
            ]);

            // Log de la création du trajet
            \Log::info('Ride created', [
                'ride_id' => $ride->id,
                'user_id' => Auth::id(),
                'departure' => $ride->departure,
                'destination' => $ride->destination,
                'confidence' => [
                    'departure' => $departureCoords['confidence'],
                    'destination' => $destinationCoords['confidence']
                ]
            ]);

            return redirect()->route('covoiturage.index')->with('success', 'Trajet ajouté avec succès!');
        } catch (\Exception $e) {
            \Log::error('Ride creation failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'input' => $request->except(['_token'])
            ]);
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'ajout du trajet.')->withInput();
        }
    }

    public function join(Request $request, $id)
    {
        // Validation
        $request->validate([
            'passenger_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20'
        ], [
            'passenger_name.required' => 'Votre nom est obligatoire',
            'passenger_name.max' => 'Le nom ne peut pas dépasser 255 caractères'
        ]);

        try {
            $ride = Ride::findOrFail($id);
            
            if ($ride->remaining_seats <= 0) {
                return redirect()->route('covoiturage.index')->with('error', 'Ce trajet est complet.');
            }

            // Vérifier que l'utilisateur n'est pas déjà dans ce trajet
            $existingPassenger = RidePassenger::where('ride_id', $ride->id)
                ->where('user_id', Auth::id())
                ->first();

            if ($existingPassenger) {
                return redirect()->route('covoiturage.index')->with('error', 'Vous êtes déjà inscrit à ce trajet.');
            }

            RidePassenger::create([
                'ride_id' => $ride->id,
                'user_id' => Auth::id(),
                'passenger_name' => strip_tags($request->input('passenger_name')),
                'phone' => $request->input('phone'),
                'status' => 'confirmed'
            ]);

            return redirect()->route('covoiturage.index')->with('success', 'Vous avez rejoint le trajet!');
        } catch (\Exception $e) {
            return redirect()->route('covoiturage.index')->with('error', 'Une erreur est survenue lors de la réservation.');
        }
    }

    /**
     * Trouver les trajets à proximité
     */
    public function findNearby(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:1|max:100'
        ]);

        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius', 10); // 10km par défaut

        $geolocationService = new GeolocationService();
        
        // Récupérer tous les trajets actifs
        $rides = Ride::with(['user', 'passengers.user'])
            ->active()
            ->get();

        $nearbyRides = [];

        foreach ($rides as $ride) {
            // Calculer la distance au départ
            $distanceToDeparture = $geolocationService->calculateDistance(
                $lat, $lng, 
                $ride->departure_lat, $ride->departure_lng
            );

            // Calculer la distance à l'arrivée
            $distanceToDestination = $geolocationService->calculateDistance(
                $lat, $lng, 
                $ride->destination_lat, $ride->destination_lng
            );

            // Si le trajet est à proximité du départ ou de l'arrivée
            if ($distanceToDeparture <= $radius || $distanceToDestination <= $radius) {
                $nearbyRides[] = [
                    'ride' => $ride,
                    'distance_to_departure' => round($distanceToDeparture, 1),
                    'distance_to_destination' => round($distanceToDestination, 1),
                    'closest_point' => $distanceToDeparture < $distanceToDestination ? 'departure' : 'destination'
                ];
            }
        }

        // Trier par distance
        usort($nearbyRides, function($a, $b) {
            $distanceA = min($a['distance_to_departure'], $a['distance_to_destination']);
            $distanceB = min($b['distance_to_departure'], $b['distance_to_destination']);
            return $distanceA <=> $distanceB;
        });

        return response()->json([
            'rides' => $nearbyRides,
            'user_location' => ['lat' => $lat, 'lng' => $lng],
            'radius' => $radius
        ]);
    }

    /**
     * Obtenir les coordonnées d'une adresse
     */
    public function geocode(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255'
        ]);

        $geolocationService = new GeolocationService();
        $coordinates = $geolocationService->getCoordinates($request->input('address'));

        return response()->json($coordinates);
    }

    /**
     * Obtenir l'adresse à partir des coordonnées
     */
    public function reverseGeocode(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180'
        ]);

        $geolocationService = new GeolocationService();
        $address = $geolocationService->getAddress(
            $request->input('lat'), 
            $request->input('lng')
        );

        return response()->json($address);
    }
}