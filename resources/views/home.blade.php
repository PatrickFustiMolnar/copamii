@extends('layouts.app')

@section('title', 'Accueil - Copamii')

@section('content')
<div class="hero">
    <h2>Bienvenue sur Copamii</h2>
    <p>Votre plateforme communautaire pour échanger, partager et voyager ensemble</p>
    <div class="hero-stats">
        <div class="stat">
            <span class="stat-number">150+</span>
            <span class="stat-label">Produits</span>
        </div>
        <div class="stat">
            <span class="stat-number">80+</span>
            <span class="stat-label">Services</span>
        </div>
        <div class="stat">
            <span class="stat-number">25+</span>
            <span class="stat-label">Trajets</span>
        </div>
    </div>
</div>

<div class="features">
    <div class="feature-card">
        <div class="feature-icon">🛍️</div>
        <h3>Produits</h3>
        <p>Achetez, vendez ou donnez des produits dans votre communauté. Trouvez des bonnes affaires et donnez une seconde vie à vos objets.</p>
        <ul class="feature-list">
            <li>✓ Vente d'objets d'occasion</li>
            <li>✓ Recherche de produits spécifiques</li>
            <li>✓ Don d'objets en bon état</li>
        </ul>
        <a href="{{ route('produits.index') }}" class="btn btn-primary">Explorer les produits</a>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">🎯</div>
        <h3>Services</h3>
        <p>Proposez vos compétences ou trouvez les services dont vous avez besoin. Une communauté de talents à votre service.</p>
        <ul class="feature-list">
            <li>✓ Cours particuliers</li>
            <li>✓ Conseils et mentoring</li>
            <li>✓ Services de traduction</li>
        </ul>
        <a href="{{ route('services.index') }}" class="btn btn-primary">Découvrir les services</a>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">🚗</div>
        <h3>Covoiturage</h3>
        <p>Partagez vos trajets et voyagez ensemble. Économisez de l'argent tout en réduisant votre empreinte carbone.</p>
        <ul class="feature-list">
            <li>✓ Trajets quotidiens</li>
            <li>✓ Voyages longue distance</li>
            <li>✓ Carte interactive des trajets</li>
        </ul>
        <a href="{{ route('covoiturage.index') }}" class="btn btn-primary">Voir les trajets</a>
    </div>
</div>

<div class="how-it-works">
    <h2>Comment ça marche ?</h2>
    <div class="steps">
        <div class="step">
            <div class="step-number">1</div>
            <h3>Inscrivez-vous</h3>
            <p>Créez votre compte en quelques minutes</p>
        </div>
        <div class="step">
            <div class="step-number">2</div>
            <h3>Explorez</h3>
            <p>Parcourez les offres et demandes de votre communauté</p>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <h3>Échangez</h3>
            <p>Contactez les autres membres et commencez à échanger</p>
        </div>
    </div>
</div>

<div class="testimonials">
    <h2>Ce que disent nos membres</h2>
    <div class="testimonial-grid">
        <div class="testimonial">
            <div class="testimonial-content">
                <p>"J'ai trouvé un excellent cours de piano grâce à Copamii. L'enseignante est formidable !"</p>
            </div>
            <div class="testimonial-author">
                <strong>Marie L.</strong>
                <span>Membre depuis 2023</span>
            </div>
        </div>
        <div class="testimonial">
            <div class="testimonial-content">
                <p>"Le covoiturage m'a fait économiser beaucoup d'argent sur mes trajets quotidiens."</p>
            </div>
            <div class="testimonial-author">
                <strong>Pierre M.</strong>
                <span>Membre depuis 2022</span>
            </div>
        </div>
        <div class="testimonial">
            <div class="testimonial-content">
                <p>"J'ai pu donner mes vieux livres et en trouver de nouveaux gratuitement."</p>
            </div>
            <div class="testimonial-author">
                <strong>Sophie D.</strong>
                <span>Membre depuis 2023</span>
            </div>
        </div>
    </div>
</div>
@endsection
