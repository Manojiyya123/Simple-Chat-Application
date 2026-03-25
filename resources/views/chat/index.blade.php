@extends('layouts.app')

@section('title', 'Chat - Chat App')

@section('styles')
<style>
    body {
        background: #fff;
    }

    .chat-container {
        height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .chat-content {
        flex: 1;
        display: flex;
        overflow: hidden;
    }

    .chat-sidebar {
        width: 300px;
        background: white;
        border-right: 1px solid #ddd;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .search-box {
        padding: 1rem;
        border-bottom: 1px solid #eee;
    }

    .search-box input {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 20px;
        font-size: 0.9rem;
        padding-left: 1rem;
    }

    .user-list {
        flex: 1;
        overflow-y: auto;
        list-style: none;
    }

    .user-item {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        gap: 0.75rem;
    }

    .user-item:hover {
        background: #f5f5f5;
    }

    .user-item.active {
        background: #E8F5E9;
        border-left: 4px solid #075E54;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        background: #075E54;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        flex-shrink: 0;
    }

    .user-info {
        flex: 1;
        min-width: 0;
    }

    .user-name {
        font-weight: 500;
        color: #333;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-status {
        font-size: 0.85rem;
        color: #999;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #fff;
    }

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

    .no-conversation {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #999;
        font-size: 1.1rem;
        text-align: center;
    }

    .no-users {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #999;
        font-size: 1rem;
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

    @media (max-width: 768px) {
        .chat-sidebar {
            width: 200px;
        }

        .message-content {
            max-width: 80%;
        }
    }
</style>
@endsection

@section('content')
<div class="chat-container">
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">💬 Chat App</div>
        <div class="navbar-user">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <!-- Chat Content -->
    <div class="chat-content">
        <!-- Sidebar with user list -->
        <div class="chat-sidebar">
            <div class="search-box">
                <input type="text" id="searchUsers" placeholder="Search users...">
            </div>

            <ul class="user-list" id="userList">
                @forelse ($users as $user)
                    <li class="user-item" onclick="selectUser({{ $user->id }}, '{{ $user->name }}')" data-user-id="{{ $user->id }}">
                        <div class="user-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <div class="user-name">{{ $user->name }}</div>
                            <div class="user-status">{{ $user->email }}</div>
                        </div>
                    </li>
                @empty
                    <div class="no-users">
                        <p>No other users available</p>
                    </div>
                @endforelse
            </ul>
        </div>

        <!-- Main chat area -->
        <div class="chat-main">
            @if ($selectedUser)
                <!-- Chat Header -->
                <div class="chat-header">
                    <h3>{{ $selectedUser->name }}</h3>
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
                            value="{{ $selectedUser->id }}"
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
            @else
                <!-- No conversation selected -->
                <div class="empty-state">
                    <div class="empty-state-icon">👋</div>
                    <p>Select a user to start chatting</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    const currentUserId = {{ auth()->id() }};

    function selectUser(userId, userName) {
        // Update active state
        document.querySelectorAll('.user-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-user-id="${userId}"]`).classList.add('active');

        // Load conversation
        loadConversation(userId);
    }

    function loadConversation(userId) {
        fetch(`/chat/conversation/${userId}`)
            .then(response => response.text())
            .then(html => {
                document.querySelector('.chat-main').innerHTML = html;
                
                // Scroll to bottom
                const messagesContainer = document.getElementById('messagesContainer');
                if (messagesContainer) {
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }

                // Attach form handler
                const messageForm = document.getElementById('messageForm');
                if (messageForm) {
                    messageForm.onsubmit = sendMessage;
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function sendMessage(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const messageInput = document.getElementById('messageInput');

        fetch('{{ route("chat.send") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                
                // Reload messages
                const receiverId = formData.get('receiver_id');
                loadConversation(receiverId);
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Search functionality
    document.getElementById('searchUsers').addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('.user-item').forEach(item => {
            const userName = item.querySelector('.user-name').textContent.toLowerCase();
            const userEmail = item.querySelector('.user-status').textContent.toLowerCase();
            
            if (userName.includes(searchTerm) || userEmail.includes(searchTerm)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Auto-scroll to bottom on page load
    window.addEventListener('load', function() {
        const messagesContainer = document.getElementById('messagesContainer');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    });
</script>
@endsection
