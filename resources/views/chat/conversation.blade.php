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
