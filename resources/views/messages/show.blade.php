@extends('layouts.app')

@section('title', 'Conversation avec ' . $otherUser->name . ' - Copamii')

@section('content')
<div class="conversation-container">
    <div class="conversation-header">
        <div class="conversation-user">
            <div class="avatar-circle">
                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
            </div>
            <div class="user-info">
                <h3>{{ $otherUser->name }}</h3>
                <p>{{ $otherUser->email }}</p>
            </div>
        </div>
        <div class="conversation-actions">
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">Retour</a>
            <a href="{{ route('messages.create', $otherUser->id) }}" class="btn btn-primary">Nouveau message</a>
        </div>
    </div>

    <div class="messages-list" id="messagesList">
        @foreach($messages as $message)
            <div class="message-item {{ $message->sender_id == Auth::id() ? 'sent' : 'received' }}">
                <div class="message-content">
                    @if($message->subject)
                        <div class="message-subject">{{ $message->subject }}</div>
                    @endif
                    <div class="message-text">{{ $message->content }}</div>
                    <div class="message-time">
                        {{ $message->created_at->format('d/m/Y H:i') }}
                        @if($message->sender_id == Auth::id())
                            @if($message->is_read)
                                <span class="read-status">✓✓</span>
                            @else
                                <span class="unread-status">✓</span>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="message-form-container">
        <form action="{{ route('messages.store') }}" method="POST" class="message-form">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
            <div class="form-group">
                <input type="text" name="subject" placeholder="Sujet (optionnel)" class="form-control">
            </div>
            <div class="form-group">
                <textarea name="content" placeholder="Tapez votre message..." required class="form-control" rows="3"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </div>
        </form>
    </div>
</div>

<style>
.conversation-container {
    max-width: 800px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    height: calc(100vh - 200px);
}

.conversation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border-radius: 10px;
    border: 1px solid #334155;
    margin-bottom: 1rem;
}

.conversation-user {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.2rem;
}

.user-info h3 {
    color: #e2e8f0;
    margin: 0;
    font-size: 1.2rem;
}

.user-info p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.9rem;
}

.conversation-actions {
    display: flex;
    gap: 0.5rem;
}

.messages-list {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: 10px;
    border: 1px solid #334155;
    margin-bottom: 1rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.message-item {
    display: flex;
    margin-bottom: 1rem;
}

.message-item.sent {
    justify-content: flex-end;
}

.message-item.received {
    justify-content: flex-start;
}

.message-content {
    max-width: 70%;
    padding: 1rem;
    border-radius: 15px;
    position: relative;
}

.message-item.sent .message-content {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    border-bottom-right-radius: 5px;
}

.message-item.received .message-content {
    background: linear-gradient(135deg, #334155 0%, #475569 100%);
    color: #e2e8f0;
    border-bottom-left-radius: 5px;
}

.message-subject {
    font-weight: bold;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    opacity: 0.9;
}

.message-text {
    line-height: 1.4;
    word-wrap: break-word;
}

.message-time {
    font-size: 0.8rem;
    opacity: 0.7;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.read-status {
    color: #10b981;
}

.unread-status {
    color: #94a3b8;
}

.message-form-container {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border-radius: 10px;
    border: 1px solid #334155;
    padding: 1.5rem;
}

.message-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-control {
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

.form-actions {
    display: flex;
    justify-content: flex-end;
}

@media (max-width: 768px) {
    .conversation-container {
        height: calc(100vh - 150px);
    }
    
    .conversation-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .conversation-actions {
        width: 100%;
        justify-content: center;
    }
    
    .message-content {
        max-width: 85%;
    }
    
    .message-form {
        gap: 0.8rem;
    }
}
</style>

<script>
// Auto-scroll vers le bas des messages
document.addEventListener('DOMContentLoaded', function() {
    const messagesList = document.getElementById('messagesList');
    messagesList.scrollTop = messagesList.scrollHeight;
});

// Auto-refresh des messages toutes les 30 secondes
setInterval(function() {
    fetch('{{ route("messages.show", $otherUser->id) }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        // Mettre à jour seulement la liste des messages
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newMessagesList = doc.getElementById('messagesList');
        if (newMessagesList) {
            document.getElementById('messagesList').innerHTML = newMessagesList.innerHTML;
            // Auto-scroll vers le bas
            document.getElementById('messagesList').scrollTop = document.getElementById('messagesList').scrollHeight;
        }
    })
    .catch(error => console.log('Erreur lors du rafraîchissement:', error));
}, 30000);
</script>
@endsection
