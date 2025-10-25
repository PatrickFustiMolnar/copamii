@extends('layouts.app')

@section('title', 'Nouveau message - Copamii')

@section('content')
<div class="page-header">
    <h2>✉️ Nouveau message</h2>
    <p>Envoyez un message à un membre de la communauté</p>
</div>

<div class="message-create-container">
    <form action="{{ route('messages.store') }}" method="POST" class="message-form">
        @csrf
        <div class="form-group">
            <label for="receiver_id">Destinataire</label>
            <select name="receiver_id" id="receiver_id" required class="form-control">
                <option value="">Sélectionner un destinataire</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $selectedUser && $selectedUser->id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label for="subject">Sujet (optionnel)</label>
            <input type="text" name="subject" id="subject" class="form-control" placeholder="Sujet du message">
        </div>
        
        <div class="form-group">
            <label for="content">Message</label>
            <textarea name="content" id="content" required class="form-control" rows="6" placeholder="Tapez votre message ici..."></textarea>
            <small class="form-help">Maximum 2000 caractères</small>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Envoyer le message</button>
        </div>
    </form>
</div>

<style>
.message-create-container {
    max-width: 600px;
    margin: 0 auto;
}

.message-form {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    padding: 2rem;
    border-radius: 15px;
    border: 1px solid #334155;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
    color: #e2e8f0;
}

.form-control {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #334155;
    border-radius: 8px;
    background: rgba(15, 23, 42, 0.5);
    color: #e2e8f0;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
}

.form-control::placeholder {
    color: #94a3b8;
}

.form-help {
    color: #94a3b8;
    font-size: 0.9rem;
    margin-top: 0.25rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .message-create-container {
        margin: 0 1rem;
    }
    
    .message-form {
        padding: 1.5rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}
</style>

<script>
// Compteur de caractères
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('content');
    const maxLength = 2000;
    
    // Créer le compteur
    const counter = document.createElement('div');
    counter.className = 'char-counter';
    counter.style.cssText = 'text-align: right; color: #94a3b8; font-size: 0.9rem; margin-top: 0.25rem;';
    textarea.parentNode.appendChild(counter);
    
    function updateCounter() {
        const remaining = maxLength - textarea.value.length;
        counter.textContent = `${remaining} caractères restants`;
        
        if (remaining < 100) {
            counter.style.color = '#ef4444';
        } else if (remaining < 300) {
            counter.style.color = '#f59e0b';
        } else {
            counter.style.color = '#94a3b8';
        }
    }
    
    textarea.addEventListener('input', updateCounter);
    updateCounter();
    
    // Validation en temps réel
    textarea.addEventListener('input', function() {
        if (this.value.length > maxLength) {
            this.value = this.value.substring(0, maxLength);
            updateCounter();
        }
    });
});
</script>
@endsection
