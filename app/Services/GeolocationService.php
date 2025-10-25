<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GeolocationService
{
    private $apiKey;
    private $baseUrl = 'https://api.opencagedata.com/geocode/v1/json';

    public function __construct()
    {
        $this->apiKey = config('services.opencage.api_key');
    }

    /**
     * Obtenir les coordonnées d'une adresse
     */
    public function getCoordinates(string $address): array
    {
        $cacheKey = 'geocoding_' . md5($address);
        
        return Cache::remember($cacheKey, 3600, function () use ($address) {
            try {
                $response = Http::timeout(10)->get($this->baseUrl, [
                    'q' => $address,
                    'key' => $this->apiKey,
                    'limit' => 1,
                    'countrycode' => 'fr',
                    'language' => 'fr'
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['results'][0])) {
                        $result = $data['results'][0];
                        return [
                            'lat' => $result['geometry']['lat'],
                            'lng' => $result['geometry']['lng'],
                            'formatted_address' => $result['formatted'],
                            'confidence' => $result['confidence'] ?? 0
                        ];
                    }
                }

                Log::warning('Geocoding failed', [
                    'address' => $address,
                    'response' => $response->body()
                ]);

                return $this->getFallbackCoordinates($address);
            } catch (\Exception $e) {
                Log::error('Geocoding error', [
                    'address' => $address,
                    'error' => $e->getMessage()
                ]);

                return $this->getFallbackCoordinates($address);
            }
        });
    }

    /**
     * Obtenir l'adresse à partir des coordonnées
     */
    public function getAddress(float $lat, float $lng): array
    {
        $cacheKey = 'reverse_geocoding_' . md5($lat . ',' . $lng);
        
        return Cache::remember($cacheKey, 3600, function () use ($lat, $lng) {
            try {
                $response = Http::timeout(10)->get($this->baseUrl, [
                    'q' => $lat . ',' . $lng,
                    'key' => $this->apiKey,
                    'limit' => 1,
                    'language' => 'fr'
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    if (isset($data['results'][0])) {
                        $result = $data['results'][0];
                        return [
                            'formatted_address' => $result['formatted'],
                            'confidence' => $result['confidence'] ?? 0
                        ];
                    }
                }

                return ['formatted_address' => 'Adresse inconnue', 'confidence' => 0];
            } catch (\Exception $e) {
                Log::error('Reverse geocoding error', [
                    'lat' => $lat,
                    'lng' => $lng,
                    'error' => $e->getMessage()
                ]);

                return ['formatted_address' => 'Adresse inconnue', 'confidence' => 0];
            }
        });
    }

    /**
     * Calculer la distance entre deux points
     */
    public function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371; // Rayon de la Terre en km

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng/2) * sin($dLng/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }

    /**
     * Trouver les trajets à proximité
     */
    public function findNearbyRides(float $lat, float $lng, float $radiusKm = 10): array
    {
        // Cette méthode sera implémentée dans le contrôleur Ride
        // pour éviter les dépendances circulaires
        return [];
    }

    /**
     * Coordonnées de fallback pour les villes françaises
     */
    private function getFallbackCoordinates(string $address): array
    {
        $fallbackCities = [
            'paris' => ['lat' => 48.8566, 'lng' => 2.3522],
            'versailles' => ['lat' => 48.8014, 'lng' => 2.1301],
            'orly' => ['lat' => 48.7233, 'lng' => 2.3794],
            'créteil' => ['lat' => 48.7904, 'lng' => 2.4556],
            'boulogne-billancourt' => ['lat' => 48.8355, 'lng' => 2.2413],
            'nanterre' => ['lat' => 48.8922, 'lng' => 2.2158],
            'saint-germain-en-laye' => ['lat' => 48.8978, 'lng' => 2.0931],
            'rambouillet' => ['lat' => 48.6434, 'lng' => 1.8293],
            'fontainebleau' => ['lat' => 48.4047, 'lng' => 2.7012],
            'lyon' => ['lat' => 45.7640, 'lng' => 4.8357],
            'marseille' => ['lat' => 43.2965, 'lng' => 5.3698],
            'toulouse' => ['lat' => 43.6047, 'lng' => 1.4442],
            'nice' => ['lat' => 43.7102, 'lng' => 7.2620],
            'nantes' => ['lat' => 47.2184, 'lng' => -1.5536],
            'strasbourg' => ['lat' => 48.5734, 'lng' => 7.7521],
            'montpellier' => ['lat' => 43.6110, 'lng' => 3.8767],
            'bordeaux' => ['lat' => 44.8378, 'lng' => -0.5792],
            'lille' => ['lat' => 50.6292, 'lng' => 3.0573],
            'rennes' => ['lat' => 48.1173, 'lng' => -1.6778],
            'reims' => ['lat' => 49.2583, 'lng' => 4.0317]
        ];

        $addressLower = strtolower(trim($address));
        
        foreach ($fallbackCities as $city => $coords) {
            if (strpos($addressLower, $city) !== false) {
                return [
                    'lat' => $coords['lat'],
                    'lng' => $coords['lng'],
                    'formatted_address' => ucfirst($city),
                    'confidence' => 0.5
                ];
            }
        }

        // Coordonnées par défaut (Paris)
        return [
            'lat' => 48.8566,
            'lng' => 2.3522,
            'formatted_address' => 'Paris, France',
            'confidence' => 0.1
        ];
    }

    /**
     * Valider les coordonnées
     */
    public function isValidCoordinates(float $lat, float $lng): bool
    {
        return $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180;
    }

    /**
     * Obtenir les coordonnées de l'utilisateur via le navigateur
     */
    public function getUserLocation(): array
    {
        // Cette méthode sera utilisée côté client avec JavaScript
        return [
            'lat' => null,
            'lng' => null,
            'accuracy' => null,
            'error' => 'Cette méthode doit être appelée côté client'
        ];
    }
}
