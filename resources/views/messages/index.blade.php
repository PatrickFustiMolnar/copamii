@extends('layouts.app')

@section('title', 'Messages - Copamii')

@section('content')
<div class="page-header">
    <h2>💬 Messages</h2>
    <p>Communiquez avec les autres membres de la communauté</p>
    <div class="page-stats">
        <div class="stat-item">
            <span class="stat-number">{{ count($conversations) }}</span>
            <span class="stat-label">Conversations</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">{{ $unreadCount }}</span>
            <span class="stat-label">Non lus</span>
        </div>
    </div>
</div>

<div class="messages-container">
    <div class="messages-header">
        <h3>Conversations</h3>
        <a href="{{ route('messages.create') }}" class="btn btn-primary">Nouveau message</a>
    </div>

    @if($conversations->count() > 0)
        <div class="conversations-list">
            @foreach($conversations as $conversation)
                @php
                    $otherUser = $conversation->sender_id == Auth::id() ? $conversation->receiver : $conversation->sender;
                    $unreadCount = Message::where('sender_id', $otherUser->id)
                        ->where('receiver_id', Auth::id())
                        ->where('is_read', false)
                        ->count();
                @endphp
                <div class="conversation-item {{ $unreadCount > 0 ? 'unread' : '' }}" 
                     onclick="location.href='{{ route('messages.show', $otherUser->id) }}'">
                    <div class="conversation-avatar">
                        <div class="avatar-circle">
                            {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                        </div>
                        @if($unreadCount > 0)
                            <div class="unread-badge">{{ $unreadCount }}</div>
                        @endif
                    </div>
                    <div class="conversation-content">
                        <div class="conversation-header">
                            <h4>{{ $otherUser->name }}</h4>
                            <span class="conversation-time">
                                {{ $conversation->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <div class="conversation-preview">
                            <p>{{ Str::limit($conversation->content, 100) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-messages">
            <div class="no-messages-icon">💬</div>
            <h3>Aucune conversation</h3>
            <p>Commencez une conversation avec un autre membre de la communauté.</p>
            <a href="{{ route('messages.create') }}" class="btn btn-primary">Envoyer un message</a>
        </div>
    @endif
</div>

<style>
.messages-container {
    max-width: 800px;
    margin: 0 auto;
}

.messages-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #334155;
}

.messages-header h3 {
    color: #e2e8f0;
    margin: 0;
}

.conversations-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.conversation-item {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.conversation-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    border-color: #60a5fa;
}

.conversation-item.unread {
    border-color: #3b82f6;
    background: linear-gradient(135deg, #1e3a8a 0%, #1e293b 100%);
}

.conversation-avatar {
    position: relative;
    flex-shrink: 0;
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

.unread-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
}

.conversation-content {
    flex: 1;
    min-width: 0;
}

.conversation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.conversation-header h4 {
    color: #e2e8f0;
    margin: 0;
    font-size: 1.1rem;
}

.conversation-time {
    color: #94a3b8;
    font-size: 0.9rem;
}

.conversation-preview p {
    color: #cbd5e1;
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.4;
}

.no-messages {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border-radius: 15px;
    border: 1px solid #334155;
}

.no-messages-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.no-messages h3 {
    color: #e2e8f0;
    margin-bottom: 1rem;
}

.no-messages p {
    color: #cbd5e1;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .messages-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .conversation-item {
        padding: 1rem;
    }
    
    .conversation-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .conversation-time {
        font-size: 0.8rem;
    }
}
</style>
@endsection
