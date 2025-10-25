<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        // Récupérer les conversations (derniers messages avec chaque utilisateur)
        $conversations = Message::with(['sender', 'receiver'])
            ->where(function($query) use ($userId) {
                $query->where('sender_id', $userId)
                      ->orWhere('receiver_id', $userId);
            })
            ->select('*', DB::raw('MAX(created_at) as last_message_at'))
            ->groupBy(DB::raw('CASE 
                WHEN sender_id = ' . $userId . ' THEN receiver_id 
                ELSE sender_id 
            END'))
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Compter les messages non lus
        $unreadCount = Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();

        return view('messages.index', compact('conversations', 'unreadCount'));
    }

    public function show($userId)
    {
        $currentUserId = Auth::id();
        $otherUser = User::findOrFail($userId);
        
        // Récupérer la conversation avec cet utilisateur
        $messages = Message::with(['sender', 'receiver'])
            ->conversation($currentUserId, $userId)
            ->orderBy('created_at', 'asc')
            ->get();

        // Marquer les messages comme lus
        Message::where('receiver_id', $currentUserId)
            ->where('sender_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('messages.show', compact('messages', 'otherUser'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string|max:2000'
        ], [
            'receiver_id.required' => 'Le destinataire est obligatoire',
            'receiver_id.exists' => 'L\'utilisateur n\'existe pas',
            'content.required' => 'Le message est obligatoire',
            'content.max' => 'Le message ne peut pas dépasser 2000 caractères',
            'subject.max' => 'Le sujet ne peut pas dépasser 255 caractères'
        ]);

        // Empêcher l'envoi de message à soi-même
        if ($request->receiver_id == Auth::id()) {
            return back()->withErrors(['receiver_id' => 'Vous ne pouvez pas vous envoyer de message.']);
        }

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject' => strip_tags(trim($request->subject)),
            'content' => strip_tags(trim($request->content))
        ]);

        // Log de l'envoi de message
        \Log::info('Message sent', [
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message_id' => $message->id
        ]);

        return redirect()->route('messages.show', $request->receiver_id)
            ->with('success', 'Message envoyé avec succès !');
    }

    public function create($userId = null)
    {
        $users = User::where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedUser = $userId ? User::find($userId) : null;

        return view('messages.create', compact('users', 'selectedUser'));
    }

    public function markAsRead($messageId)
    {
        $message = Message::where('id', $messageId)
            ->where('receiver_id', Auth::id())
            ->firstOrFail();

        $message->markAsRead();

        return response()->json(['success' => true]);
    }

    public function getUnreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
