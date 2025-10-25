@extends('layouts.app')

@section('title', 'Connexion - Copamii')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2>Connexion</h2>
        <p>Connectez-vous à votre compte Copamii</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember">
                    Se souvenir de moi
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Se connecter</button>
            </div>
        </form>

        <div class="auth-links">
            <p>Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
        </div>
    </div>
</div>
@endsection
