@extends('layouts.app')

@section('title', 'Covoiturage - Copamii')

@section('additional-head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 10px;
            border: 1px solid #334155;
            margin-bottom: 2rem;
        }
        .map-container {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border: 1px solid #334155;
        }
        .map-controls {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        .map-controls button {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .map-controls button:hover {
            background: #2563eb;
        }
        .map-controls button.active {
            background: #1d4ed8;
        }
        .ride-marker {
            background: #3b82f6;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        .ride-marker.available {
            background: #10b981;
        }
        .ride-marker.full {
            background: #ef4444;
        }
        .ride-marker.destination {
            background: #8b5cf6;
            font-size: 16px;
        }
        .route-line {
            stroke: #3b82f6;
            stroke-width: 3;
            stroke-opacity: 0.8;
            fill: none;
        }
        .route-line.available {
            stroke: #10b981;
        }
        .route-line.full {
            stroke: #ef4444;
        }
        
        /* Enhanced marker styles */
        .ride-marker {
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            border: 2px solid white;
        }
        
        .ride-marker.departure.available {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .ride-marker.departure.full {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .ride-marker.destination {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            color: white;
        }
        
        .marker-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .marker-icon {
            font-size: 16px;
            margin-bottom: 2px;
        }
        
        .marker-seats {
            font-size: 12px;
            font-weight: bold;
        }
        
        .marker-label {
            font-size: 10px;
            font-weight: bold;
        }
        
        /* Enhanced popup styles */
        .ride-popup {
            min-width: 280px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .popup-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .popup-header h4 {
            margin: 0;
            color: #1e293b;
            font-size: 16px;
        }
        
        .popup-price {
            background: #3b82f6;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .popup-details {
            margin-bottom: 12px;
        }
        
        .popup-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
            font-size: 14px;
        }
        
        .popup-label {
            color: #6b7280;
            font-weight: 500;
        }
        
        .popup-value {
            color: #1e293b;
            font-weight: 600;
        }
        
        .popup-value.available {
            color: #10b981;
        }
        
        .popup-value.full {
            color: #ef4444;
        }
        
        .popup-actions {
            text-align: center;
        }
        
        .popup-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        
        .popup-btn:hover {
            background: #2563eb;
        }
        
        .popup-status {
            color: #ef4444;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
@endsection

@section('content')
<div class="page-header">
    <h2>Covoiturage</h2>
    <p>Partagez vos trajets et voyagez ensemble</p>
    <div class="page-stats">
        <div class="stat-item">
            <span class="stat-number">{{ count($rides) }}</span>
            <span class="stat-label">Trajets</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $rides->where('remaining_seats', '>', 0)->count() }}</span>
            <span class="stat-label">Disponibles</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $rides->sum('remaining_seats') }}</span>
            <span class="stat-label">Places libres</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $rides->pluck('departure')->unique()->count() }}</span>
            <span class="stat-label">Villes</span>
        </div>
    </div>
</div>

<div class="search-container">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Rechercher un trajet..." onkeyup="searchRides()">
        <button type="button" onclick="searchRides()">🔍</button>
    </div>
</div>

<div class="map-container">
    <h3>🗺️ Carte des trajets</h3>
    <div class="map-controls">
        <button onclick="showAllRides()" class="active" id="showAllBtn">Tous les trajets</button>
        <button onclick="showAvailableRides()" id="showAvailableBtn">Places disponibles</button>
        <button onclick="centerMap()" id="centerBtn">Centrer la carte</button>
    </div>
    <div id="map"></div>
</div>

<div class="tabs">
    <button class="tab-button active" onclick="switchTab('rejoindre')">Rejoindre</button>
    <button class="tab-button" onclick="switchTab('conducteur')">Conducteur</button>
</div>

<div id="rejoindre" class="tab-content active">
    <div class="section-header">
        <h3>Trajets disponibles</h3>
        <button class="btn btn-secondary" onclick="toggleForm('add-ride-form')">Proposer un trajet</button>
    </div>
    
    <div class="rides-grid" id="ridesGridRejoindre">
        @foreach($rides as $ride)
            <div class="ride-card" data-departure="{{ strtolower($ride->departure) }}" data-destination="{{ strtolower($ride->destination) }}" data-driver="{{ strtolower($ride->user->name) }}">
                <div class="ride-info">
                    <h4>{{ $ride->departure }} → {{ $ride->destination }}</h4>
                    <div class="ride-details">
                        <p><strong>Date:</strong> {{ $ride->date->format('d/m/Y') }}</p>
                        <p><strong>Heure:</strong> {{ $ride->time }}</p>
                        <p><strong>Conducteur:</strong> {{ $ride->user->name }}</p>
                        <p><strong>Places disponibles:</strong> {{ $ride->remaining_seats }}</p>
                        <p><strong>Prix:</strong> {{ $ride->price }}€</p>
                    </div>
                    
                    @if($ride->passengers->count() > 0)
                        <div class="passengers">
                            <strong>Passagers:</strong>
                            <ul>
                                @foreach($ride->passengers as $passenger)
                                    <li>{{ $passenger->passenger_name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @if($ride->remaining_seats > 0)
                        <form action="{{ route('covoiturage.join', $ride->id) }}" method="POST" class="join-form">
                            @csrf
                            <input type="text" name="passenger_name" placeholder="Votre nom" required>
                            <input type="tel" name="phone" placeholder="Téléphone (optionnel)">
                            <button type="submit" class="btn btn-primary">Rejoindre</button>
                        </form>
                    @else
                        <p class="full-ride">Trajet complet</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<div id="conducteur" class="tab-content">
    <div class="section-header">
        <h3>Proposer un trajet</h3>
        <button class="btn btn-secondary" onclick="toggleForm('add-ride-form')">Nouveau trajet</button>
    </div>
    
    <div class="rides-grid" id="ridesGridConducteur">
        @foreach($rides as $ride)
            @if(isset($ride['role']) && $ride['role'] == 'rejoindre')
                <div class="ride-card" data-departure="{{ strtolower($ride['departure']) }}" data-destination="{{ strtolower($ride['destination']) }}" data-driver="{{ strtolower($ride['driver']) }}">
                    <div class="ride-info">
                        <h4>{{ $ride['departure'] }} → {{ $ride['destination'] }}</h4>
                        <div class="ride-details">
                            <p><strong>Date:</strong> {{ date('d/m/Y', strtotime($ride['date'])) }}</p>
                            <p><strong>Heure:</strong> {{ $ride['time'] }}</p>
                            <p><strong>Demandé par:</strong> {{ $ride['driver'] }}</p>
                            <p><strong>Prix proposé:</strong> {{ $ride['price'] }}€</p>
                        </div>
                        <p class="ride-request">Demande de covoiturage</p>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>

<div id="add-ride-form" class="form-modal" style="display: none;">
    <div class="form-content">
        <h3>Ajouter un trajet</h3>
        <form action="{{ route('covoiturage.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="departure">Départ</label>
                <input type="text" id="departure" name="departure" required>
            </div>
            
            <div class="form-group">
                <label for="destination">Destination</label>
                <input type="text" id="destination" name="destination" required>
            </div>
            
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>
            </div>
            
            <div class="form-group">
                <label for="time">Heure</label>
                <input type="time" id="time" name="time" required>
            </div>
            
            <div class="form-group">
                <label for="driver">Votre nom</label>
                <input type="text" id="driver" name="driver" required>
            </div>
            
            <div class="form-group">
                <label for="available_seats">Places disponibles</label>
                <input type="number" id="available_seats" name="available_seats" min="1" max="8" value="3">
            </div>
            
            <div class="form-group">
                <label for="price">Prix par personne (€)</label>
                <input type="number" id="price" name="price" min="0" value="0">
            </div>
            
            <div class="form-group">
                <label for="role">Type</label>
                <select id="role" name="role">
                    <option value="">Conducteur (je propose un trajet)</option>
                    <option value="rejoindre">Passager (je cherche un trajet)</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Ajouter</button>
                <button type="button" class="btn btn-secondary" onclick="toggleForm('add-ride-form')">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Map and rides data
let map;
let rideMarkers = [];
let routeLines = [];
let rideData = @json($rides);

// Initialize map
function initMap() {
    // Center on Île-de-France region
    map = L.map('map').setView([48.8, 2.2], 9);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add all rides to map
    showAllRides();
}

// Show all rides on map
function showAllRides() {
    clearMap();
    
    rideData.forEach(ride => {
        if (!ride.departure_lat || !ride.departure_lng || !ride.destination_lat || !ride.destination_lng) return;
        
        const isAvailable = ride.remaining_seats > 0;
        const markerClass = isAvailable ? 'available' : 'full';
        
        // Create departure marker with enhanced styling
        const departureMarker = L.marker([ride.departure_lat, ride.departure_lng], {
            icon: L.divIcon({
                className: 'ride-marker departure ' + markerClass,
                html: `
                    <div class="marker-content">
                        <div class="marker-icon">🚗</div>
                        <div class="marker-seats">${ride.remaining_seats}</div>
                    </div>
                `,
                iconSize: [40, 40],
                iconAnchor: [20, 20]
            })
        });
        
        // Create destination marker with enhanced styling
        const destinationMarker = L.marker([ride.destination_lat, ride.destination_lng], {
            icon: L.divIcon({
                className: 'ride-marker destination',
                html: `
                    <div class="marker-content">
                        <div class="marker-icon">🏁</div>
                        <div class="marker-label">Arrivée</div>
                    </div>
                `,
                iconSize: [35, 35],
                iconAnchor: [17, 17]
            })
        });
        
        // Create route line
        const routeLine = L.polyline([
            [ride.departure_lat, ride.departure_lng],
            [ride.destination_lat, ride.destination_lng]
        ], {
            className: 'route-line ' + (isAvailable ? 'available' : 'full'),
            weight: 4,
            opacity: 0.8
        });
        
        // Add popup with enhanced ride details
        const popupContent = `
            <div class="ride-popup">
                <div class="popup-header">
                    <h4>${ride.departure} → ${ride.destination}</h4>
                    <span class="popup-price">${ride.price}€</span>
                </div>
                <div class="popup-details">
                    <div class="popup-row">
                        <span class="popup-label">📅 Date:</span>
                        <span class="popup-value">${new Date(ride.date).toLocaleDateString('fr-FR')}</span>
                    </div>
                    <div class="popup-row">
                        <span class="popup-label">🕐 Heure:</span>
                        <span class="popup-value">${ride.time}</span>
                    </div>
                    <div class="popup-row">
                        <span class="popup-label">👤 Conducteur:</span>
                        <span class="popup-value">${ride.user.name}</span>
                    </div>
                    <div class="popup-row">
                        <span class="popup-label">💺 Places:</span>
                        <span class="popup-value ${ride.remaining_seats > 0 ? 'available' : 'full'}">${ride.remaining_seats} disponible${ride.remaining_seats > 1 ? 's' : ''}</span>
                    </div>
                    ${ride.description ? `
                    <div class="popup-row">
                        <span class="popup-label">📝 Description:</span>
                        <span class="popup-value">${ride.description}</span>
                    </div>
                    ` : ''}
                </div>
                <div class="popup-actions">
                    ${ride.remaining_seats > 0 ? 
                        '<button onclick="joinRide(' + ride.id + ')" class="popup-btn join-btn">Rejoindre le trajet</button>' : 
                        '<span class="popup-status full">Trajet complet</span>'
                    }
                </div>
            </div>
        `;
        
        departureMarker.bindPopup(popupContent);
        departureMarker.addTo(map);
        rideMarkers.push(departureMarker);
        
        destinationMarker.addTo(map);
        rideMarkers.push(destinationMarker);
        
        routeLine.addTo(map);
        routeLines.push(routeLine);
    });
    
    updateMapControls('showAllBtn');
}

// Show only available rides
function showAvailableRides() {
    clearMap();
    
    rideData.forEach(ride => {
        if (!ride.departure_lat || !ride.departure_lng || !ride.destination_lat || !ride.destination_lng || ride.remaining_seats <= 0) return;
        
        // Create departure marker
        const departureMarker = L.marker([ride.departure_lat, ride.departure_lng], {
            icon: L.divIcon({
                className: 'ride-marker available',
                html: ride.remaining_seats,
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            })
        });
        
        // Create destination marker
        const destinationMarker = L.marker([ride.destination_lat, ride.destination_lng], {
            icon: L.divIcon({
                className: 'ride-marker destination',
                html: '🏁',
                iconSize: [25, 25],
                iconAnchor: [12, 12]
            })
        });
        
        // Create route line
        const routeLine = L.polyline([
            [ride.departure_lat, ride.departure_lng],
            [ride.destination_lat, ride.destination_lng]
        ], {
            className: 'route-line available',
            weight: 4,
            opacity: 0.8
        });
        
        const popupContent = `
            <div style="color: #333; min-width: 200px;">
                <h4 style="margin: 0 0 10px 0; color: #1e293b;">${ride.departure} → ${ride.destination}</h4>
                <p style="margin: 5px 0;"><strong>Date:</strong> ${new Date(ride.date).toLocaleDateString('fr-FR')}</p>
                <p style="margin: 5px 0;"><strong>Heure:</strong> ${ride.time}</p>
                <p style="margin: 5px 0;"><strong>Conducteur:</strong> ${ride.user.name}</p>
                <p style="margin: 5px 0;"><strong>Places:</strong> ${ride.remaining_seats}</p>
                <p style="margin: 5px 0;"><strong>Prix:</strong> ${ride.price}€</p>
                <button onclick="joinRide(${ride.id})" style="background: #3b82f6; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-top: 10px;">Rejoindre</button>
            </div>
        `;
        
        departureMarker.bindPopup(popupContent);
        departureMarker.addTo(map);
        rideMarkers.push(departureMarker);
        
        destinationMarker.addTo(map);
        rideMarkers.push(destinationMarker);
        
        routeLine.addTo(map);
        routeLines.push(routeLine);
    });
    
    updateMapControls('showAvailableBtn');
}

// Clear all markers and lines from map
function clearMap() {
    rideMarkers.forEach(marker => {
        map.removeLayer(marker);
    });
    routeLines.forEach(line => {
        map.removeLayer(line);
    });
    rideMarkers = [];
    routeLines = [];
}

// Center map on Île-de-France
function centerMap() {
    map.setView([48.8, 2.2], 9);
    updateMapControls('centerBtn');
}

// Update map control buttons
function updateMapControls(activeButtonId) {
    document.querySelectorAll('.map-controls button').forEach(btn => {
        btn.classList.remove('active');
    });
    document.getElementById(activeButtonId).classList.add('active');
}

// Join a ride (placeholder function)
function joinRide(rideId) {
    const ride = rideData.find(r => r.id === rideId);
    if (ride && ride.available_seats > 0) {
        const passengerName = prompt('Votre nom :');
        if (passengerName) {
            ride.passengers.push(passengerName);
            ride.available_seats--;
            alert('Vous avez rejoint le trajet !');
            showAllRides(); // Refresh map
        }
    }
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', function() {
    try {
        initMap();
    } catch (error) {
        console.error('Erreur lors de l\'initialisation de la carte:', error);
        // Fallback: afficher un message d'erreur
        const mapContainer = document.getElementById('map');
        if (mapContainer) {
            mapContainer.innerHTML = '<div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #ef4444; font-size: 1.2rem;">Erreur lors du chargement de la carte</div>';
        }
    }
});
</script>
@endsection
