@extends('layouts.app')

@section('title', 'Login - Chat App')

@section('content')
<div class="auth-container">
    <div class="auth-form">
        <h2>Login</h2>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required
                    placeholder="Enter your email"
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    placeholder="Enter your password"
                >
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-primary">Login</button>

            <div class="auth-link">
                Don't have an account? <a href="{{ route('register') }}">Register here</a>
            </div>
        </form>

        <div class="auth-link" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #eee; font-size: 0.85rem;">
            <strong>Demo Accounts:</strong><br>
            Email: user1@example.com | Pass: password<br>
            Email: user2@example.com | Pass: password
        </div>
    </div>
</div>
@endsection
