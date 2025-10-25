@extends('layouts.app')

@section('title', 'Services - Copamii')

@section('content')
<div class="page-header">
    <h2>Services</h2>
    <p>Découvrez les services proposés dans votre communauté</p>
    <div class="page-stats">
        <div class="stat-item">
            <span class="stat-number">{{ count($services) }}</span>
            <span class="stat-label">Services</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $services->where('role', 'prestataire')->count() }}</span>
            <span class="stat-label">Proposés</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $services->where('role', 'client')->count() }}</span>
            <span class="stat-label">Recherchés</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $services->pluck('type')->unique()->count() }}</span>
            <span class="stat-label">Catégories</span>
        </div>
    </div>
</div>

<div class="search-container">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Rechercher un service..." onkeyup="searchServices()">
        <button type="button" onclick="searchServices()">🔍</button>
    </div>
    
    <div class="filter-container">
        <div class="filter-group">
            <label for="typeFilter">Type :</label>
            <select id="typeFilter" onchange="filterServices()">
                <option value="">Tous les types</option>
                <option value="cours">Cours</option>
                <option value="pitch">Pitch</option>
                <option value="mentoring">Mentoring</option>
                <option value="traduction">Traduction</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="roleFilter">Rôle :</label>
            <select id="roleFilter" onchange="filterServices()">
                <option value="">Tous les rôles</option>
                <option value="client">Client</option>
                <option value="prestataire">Prestataire</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="priceFilter">Prix max :</label>
            <select id="priceFilter" onchange="filterServices()">
                <option value="">Tous les prix</option>
                <option value="50">Moins de 50€</option>
                <option value="100">Moins de 100€</option>
                <option value="200">Moins de 200€</option>
            </select>
        </div>
        
        <button class="btn btn-secondary" onclick="clearServiceFilters()">Effacer les filtres</button>
    </div>
</div>

<div class="tabs">
    <button class="tab-button active" onclick="switchTab('client')">Client</button>
    <button class="tab-button" onclick="switchTab('prestataire')">Prestataire</button>
</div>

<div id="client" class="tab-content active">
    <div class="section-header">
        <h3>Services recherchés</h3>
        <button class="btn btn-secondary" onclick="toggleForm('add-service-form')">Demander un service</button>
    </div>
    
    <div class="services-grid" id="servicesGridClient">
        @foreach($services as $service)
            @if($service->role == 'client')
                <div class="service-card" data-name="{{ strtolower($service->name) }}" data-description="{{ strtolower($service->description) }}" data-type="{{ strtolower($service->type) }}" data-role="{{ strtolower($service->role) }}">
                    <div class="service-info">
                        <h4>{{ $service->name }}</h4>
                        <p>{{ $service->description }}</p>
                        <div class="service-meta">
                            <span class="type-badge">{{ ucfirst($service->type) }}</span>
                            <span class="price">{{ $service->price }}€</span>
                        </div>
                        <div class="service-provider">
                            <small>Demandé par: {{ $service->user->name }}</small>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>

<div id="prestataire" class="tab-content">
    <div class="section-header">
        <h3>Services proposés</h3>
        <button class="btn btn-secondary" onclick="toggleForm('add-service-form')">Proposer un service</button>
    </div>
    
    <div class="services-grid" id="servicesGridPrestataire">
        @foreach($services as $service)
            @if($service->role == 'prestataire')
                <div class="service-card" data-name="{{ strtolower($service->name) }}" data-description="{{ strtolower($service->description) }}" data-type="{{ strtolower($service->type) }}" data-role="{{ strtolower($service->role) }}">
                    <div class="service-info">
                        <h4>{{ $service->name }}</h4>
                        <p>{{ $service->description }}</p>
                        <div class="service-meta">
                            <span class="type-badge">{{ ucfirst($service->type) }}</span>
                            <span class="price">{{ $service->price }}€</span>
                        </div>
                        <div class="service-provider">
                            <small>Proposé par: {{ $service->user->name }}</small>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>

<div id="add-service-form" class="form-modal" style="display: none;">
    <div class="form-content">
        <h3>Ajouter un service</h3>
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nom du service</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="type">Type de service</label>
                <select id="type" name="type" required>
                    <option value="cours">Cours</option>
                    <option value="pitch">Pitch</option>
                    <option value="mentoring">Mentoring</option>
                    <option value="traduction">Traduction</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="role">Vous êtes</label>
                <select id="role" name="role" required>
                    <option value="client">Client (vous cherchez ce service)</option>
                    <option value="prestataire">Prestataire (vous proposez ce service)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="provider">Votre nom</label>
                <input type="text" id="provider" name="provider" required>
            </div>
            
            <div class="form-group">
                <label for="price">Prix (€)</label>
                <input type="number" id="price" name="price" min="0" value="0">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Ajouter</button>
                <button type="button" class="btn btn-secondary" onclick="toggleForm('add-service-form')">Annuler</button>
            </div>
        </form>
    </div>
</div>
@endsection
