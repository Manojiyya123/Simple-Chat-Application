<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show chat dashboard
     */
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        $selectedUser = null;
        $messages = collect();

        // If a user is selected from query string
        if (request('user_id')) {
            $selectedUser = User::findOrFail(request('user_id'));
            $messages = auth()->user()->getConversationWith($selectedUser->id);
        }

        return view('chat.index', [
            'users' => $users,
            'selectedUser' => $selectedUser,
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id|different:' . auth()->id(),
            'message' => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => $message,
        ]);
    }

    /**
     * Get messages for a conversation
     */
    public function getMessages($userId)
    {
        $user = User::findOrFail($userId);
        $messages = auth()->user()->getConversationWith($user->id);

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    /**
     * Get all users (for AJAX/API)
     */
    public function getUsers()
    {
        $users = User::where('id', '!=', auth()->id())->get();

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * Load conversation with specific user
     */
    public function loadConversation($userId)
    {
        $user = User::findOrFail($userId);
        $messages = auth()->user()->getConversationWith($user->id);

        return view('chat.conversation-partial', [
            'user' => $user,
            'messages' => $messages,
        ]);
    }
}
