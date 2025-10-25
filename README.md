# Copamii

Une plateforme communautaire Laravel pour échanger, partager et voyager ensemble.

## Fonctionnalités

### 🛍️ Produits
- **Acheter** : Découvrez les produits à vendre dans votre communauté
- **Vendre** : Proposez vos produits à vendre, acheter ou donner

### 🎯 Services
- **Client** : Recherchez les services dont vous avez besoin
- **Prestataire** : Proposez vos services (cours, pitchs, mentoring, etc.)

### 🚗 Covoiturage
- **Rejoindre** : Trouvez des trajets disponibles et rejoignez-les
- **Conducteur** : Proposez vos trajets ou répondez aux demandes

## Installation

1. Cloner le projet
2. Installer les dépendances : `composer install`
3. Configurer le fichier `.env`
4. Générer la clé d'application : `php artisan key:generate`
5. Lancer le serveur : `php artisan serve`

## Utilisation

- Accédez à `http://localhost:8000` pour voir l'application
- Naviguez entre les différentes sections via le menu principal
- Utilisez les onglets pour basculer entre les différents rôles sur chaque page
- Ajoutez de nouveaux éléments via les formulaires modaux

## Technologies

- **Backend** : Laravel 12
- **Frontend** : HTML, CSS, JavaScript vanilla
- **Base de données** : SQLite (pour la démo)
- **Stockage** : Données en mémoire (arrays PHP)

## Structure

```
app/Http/Controllers/
├── ProductController.php      # Gestion des produits
├── ServiceController.php      # Gestion des services
└── CovoiturageController.php  # Gestion du covoiturage

resources/views/
├── layouts/app.blade.php      # Layout principal
├── home.blade.php            # Page d'accueil
├── produits/index.blade.php   # Page produits
├── services/index.blade.php   # Page services
└── covoiturage/index.blade.php # Page covoiturage

public/
├── css/style.css             # Styles CSS
└── js/app.js                 # JavaScript
```

## Notes

- Cette version utilise des données en mémoire (pas de base de données persistante)
- Les fonctionnalités de connexion/inscription ne sont pas implémentées
- L'application est optimisée pour une démonstration et un prototypage rapide