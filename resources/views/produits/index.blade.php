@extends('layouts.app')

@section('title', 'Produits - Copamii')

@section('content')
<div class="page-header">
    <h2>Produits</h2>
    <p>Découvrez les produits disponibles dans votre communauté</p>
    <div class="page-stats">
        <div class="stat-item">
            <span class="stat-number">{{ count($products) }}</span>
            <span class="stat-label">Produits</span>
        </div>
            <div class="stat-item">
                <span class="stat-number">{{ $products->where('type', 'vente')->count() }}</span>
                <span class="stat-label">À vendre</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $products->where('type', 'achat')->count() }}</span>
                <span class="stat-label">Recherchés</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $products->where('type', 'don')->count() }}</span>
                <span class="stat-label">Dons</span>
            </div>
    </div>
</div>

<div class="search-container">
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Rechercher un produit..." onkeyup="searchProducts()">
        <button type="button" onclick="searchProducts()">🔍</button>
    </div>
</div>

<div class="filters-container">
    <div class="filters">
        <div class="filter-group">
            <label for="typeFilter">Type :</label>
            <select id="typeFilter" onchange="filterProducts()">
                <option value="">Tous</option>
                <option value="vente">À vendre</option>
                <option value="achat">À acheter</option>
                <option value="don">Don</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="categoryFilter">Catégorie :</label>
            <select id="categoryFilter" onchange="filterProducts()">
                <option value="">Toutes</option>
                <option value="informatique">Informatique</option>
                <option value="transport">Transport</option>
                <option value="livres">Livres</option>
                <option value="téléphonie">Téléphonie</option>
                <option value="mobilier">Mobilier</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="priceFilter">Prix max :</label>
            <select id="priceFilter" onchange="filterProducts()">
                <option value="">Tous</option>
                <option value="50">Moins de 50€</option>
                <option value="100">Moins de 100€</option>
                <option value="200">Moins de 200€</option>
                <option value="500">Moins de 500€</option>
            </select>
        </div>
        <div class="filter-group">
            <button onclick="clearFilters()" class="btn btn-secondary">Effacer</button>
        </div>
    </div>
</div>

<div class="tabs">
    <button class="tab-button active" onclick="switchTab('acheter')">Acheter</button>
    <button class="tab-button" onclick="switchTab('vendre')">Vendre</button>
</div>

<div id="acheter" class="tab-content active">
    <div class="section-header">
        <h3>Produits à acheter</h3>
        <button class="btn btn-secondary" onclick="toggleForm('add-product-form')">Ajouter un produit</button>
    </div>
    
    <div class="products-grid" id="productsGrid">
        @foreach($products as $product)
            @if($product->type == 'vente')
                <div class="product-card" data-title="{{ strtolower($product->title) }}" data-description="{{ strtolower($product->description) }}" data-category="{{ strtolower($product->category ?? 'autre') }}">
                    <img src="{{ $product->image }}" alt="{{ $product->title }}">
                    <div class="product-info">
                        <h4>{{ $product->title }}</h4>
                        <p>{{ $product->description }}</p>
                        <div class="product-meta">
                            <span class="price">{{ $product->price }}€</span>
                            <span class="type-badge vente">À vendre</span>
                        </div>
                        <div class="product-author">
                            <small>Par {{ $product->user->name }}</small>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>

<div id="vendre" class="tab-content">
    <div class="section-header">
        <h3>Produits à vendre</h3>
        <button class="btn btn-secondary" onclick="toggleForm('add-product-form')">Ajouter un produit</button>
    </div>
    
    <div class="products-grid" id="productsGridVendre">
        @foreach($products as $product)
            @if($product->type == 'achat' || $product->type == 'don')
                <div class="product-card" data-title="{{ strtolower($product->title) }}" data-description="{{ strtolower($product->description) }}" data-category="{{ strtolower($product->category ?? 'autre') }}">
                    <img src="{{ $product->image }}" alt="{{ $product->title }}">
                    <div class="product-info">
                        <h4>{{ $product->title }}</h4>
                        <p>{{ $product->description }}</p>
                        <div class="product-meta">
                            <span class="price">{{ $product->price == 0 ? 'Gratuit' : $product->price . '€' }}</span>
                            <span class="type-badge {{ $product->type }}">{{ ucfirst($product->type) }}</span>
                        </div>
                        <div class="product-author">
                            <small>Par {{ $product->user->name }}</small>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>

<div id="add-product-form" class="form-modal" style="display: none;">
    <div class="form-content">
        <h3>Ajouter un produit</h3>
        <form action="{{ route('produits.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="title">Titre du produit</label>
                <input type="text" id="title" name="title" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type" required>
                    <option value="vente">À vendre</option>
                    <option value="achat">À acheter</option>
                    <option value="don">Don</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="category">Catégorie</label>
                <select id="category" name="category">
                    <option value="">Sélectionner une catégorie</option>
                    <option value="informatique">Informatique</option>
                    <option value="transport">Transport</option>
                    <option value="livres">Livres</option>
                    <option value="téléphonie">Téléphonie</option>
                    <option value="mobilier">Mobilier</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="condition">État</label>
                <select id="condition" name="condition">
                    <option value="">Sélectionner un état</option>
                    <option value="neuf">Neuf</option>
                    <option value="bon état">Bon état</option>
                    <option value="correct">Correct</option>
                    <option value="usé">Usé</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Prix (€)</label>
                <input type="number" id="price" name="price" min="0" value="0">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Ajouter</button>
                <button type="button" class="btn btn-secondary" onclick="toggleForm('add-product-form')">Annuler</button>
            </div>
        </form>
    </div>
</div>
@endsection
