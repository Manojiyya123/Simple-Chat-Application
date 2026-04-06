@extends('layouts.app')

@section('title', 'Chat with ' . $user->name)

@section('styles')
<style>
    .chat-header {
        background: #075E54;
        color: white;
        padding: 1rem;
        border-bottom: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 60px;
    }

    .chat-header h3 {
        margin: 0;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
        background: #f9f9f9;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        min-height: calc(100vh - 140px);
    }

    .message-group {
        display: flex;
        margin-bottom: 0.5rem;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .message-group.sent {
        justify-content: flex-end;
    }

    .message-group.received {
        justify-content: flex-start;
    }

    .message-content {
        max-width: 60%;
        padding: 0.75rem 1rem;
        border-radius: 18px;
        word-wrap: break-word;
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .message-group.sent .message-content {
        background: #075E54;
        color: white;
        border-bottom-right-radius: 4px;
    }

    .message-group.received .message-content {
        background: #e5e5ea;
        color: #333;
        border-bottom-left-radius: 4px;
    }

    .message-time {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.25rem;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #999;
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .chat-input-area {
        padding: 1rem;
        background: white;
        border-top: 1px solid #ddd;
        display: flex;
        gap: 0.5rem;
    }

    .chat-input-area form {
        display: flex;
        gap: 0.5rem;
        width: 100%;
    }

    .chat-input-area input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1px solid #ddd;
        border-radius: 20px;
        font-size: 0.95rem;
        transition: border-color 0.3s;
    }

    .chat-input-area input:focus {
        outline: none;
        border-color: #075E54;
    }

    .chat-input-area button {
        background: #075E54;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 20px;
        cursor: pointer;
        font-weight: 500;
        transition: background 0.3s;
    }

    .chat-input-area button:hover:not(:disabled) {
        background: #054A3F;
    }

    .chat-input-area button:disabled {
        background: #999;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .message-content {
            max-width: 80%;
        }

        .chat-input-area {
            padding: 0.75rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Chat Header -->
<div class="chat-header">
    <h3>{{ $user->name }}</h3>
</div>

<!-- Messages -->
<div class="chat-messages" id="messagesContainer">
    @forelse ($messages as $message)
        <div class="message-group {{ $message->isFromCurrentUser() ? 'sent' : 'received' }}">
            <div>
                <div class="message-content">
                    {{ $message->message }}
                </div>
                <div class="message-time">
                    {{ $message->created_at->format('H:i') }}
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">💭</div>
            <p>No messages yet. Start the conversation!</p>
        </div>
    @endforelse
</div>

<!-- Input Area -->
<div class="chat-input-area">
    <form id="messageForm" onsubmit="sendMessage(event)" autocomplete="off">
        @csrf
        <input 
            type="hidden" 
            name="receiver_id" 
            value="{{ $user->id }}"
        >
        <input 
            type="text" 
            id="messageInput"
            name="message" 
            placeholder="Type a message..." 
            required
        >
        <button type="submit" id="sendBtn">Send</button>
    </form>
</div>
@endsection
