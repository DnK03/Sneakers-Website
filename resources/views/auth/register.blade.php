@extends('layouts.app')

@section('title', 'Register')

@section('styles')
<style>
    .auth-container {
        max-width: 450px;
        margin: 4rem auto;
        background: white;
        padding: 3rem;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #2d3748;
    }
    
    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 5px;
        font-size: 1rem;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #667eea;
    }
    
    .error-message {
        color: #e53e3e;
        font-size: 0.9rem;
        margin-top: 0.25rem;
    }
</style>
@endsection

@section('content')
<div class="auth-container">
    <h1 style="text-align: center; font-size: 2rem; margin-bottom: 2rem; color: #667eea;">
        👟 Înregistrare
    </h1>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <div class="form-group">
            <label for="name">Nume</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="email">Adresă Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password">Parolă</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password_confirmation">Confirmă Parola</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        
        <button type="submit" class="btn" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-bottom: 1rem;">
            Înregistrează-te
        </button>
        
        <div style="text-align: center;">
            <p style="color: #718096;">
                Ai deja cont? 
                <a href="{{ route('login') }}" style="color: #667eea; text-decoration: none; font-weight: 600;">
                    Autentifică-te
                </a>
            </p>
        </div>
    </form>
</div>
@endsection
