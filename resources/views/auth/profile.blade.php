@extends('layouts.app')

@section('title', 'Mon Profil - Copamii')

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <h2>Mon Profil</h2>
        <p>Gérez vos informations personnelles</p>
    </div>

    <div class="profile-content">
        <div class="profile-info">
            <h3>Informations personnelles</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="name">Nom complet :</label>
                    <input type="text" id="name" name="name" value="{{ $user->name }}" required>
                    @error('name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}" required>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Téléphone :</label>
                    <input type="tel" id="phone" name="phone" value="{{ $user->phone }}">
                    @error('phone')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bio">Bio :</label>
                    <textarea id="bio" name="bio" rows="4">{{ $user->bio }}</textarea>
                    @error('bio')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>

        <div class="profile-stats">
            <h3>Mes statistiques</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">{{ $user->products()->count() }}</span>
                    <span class="stat-label">Produits</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $user->services()->count() }}</span>
                    <span class="stat-label">Services</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $user->rides()->count() }}</span>
                    <span class="stat-label">Trajets</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $user->ridePassengers()->count() }}</span>
                    <span class="stat-label">Réservations</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
