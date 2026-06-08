@extends('layouts.app')

@section('title', 'Editează Produs')

@section('styles')
<style>
    .form-container {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        max-width: 800px;
        margin: 0 auto;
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
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 5px;
        font-family: inherit;
        font-size: 1rem;
    }
    
    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    
    .form-group small {
        display: block;
        margin-top: 0.25rem;
        color: #718096;
        font-size: 0.9rem;
    }
    
    .error-message {
        color: #e53e3e;
        font-size: 0.9rem;
        margin-top: 0.25rem;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .current-image {
        margin-top: 0.5rem;
        padding: 1rem;
        background: #f7fafc;
        border-radius: 5px;
    }
    
    .current-image img {
        max-width: 200px;
        border-radius: 5px;
    }
</style>
@endsection

@section('content')
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="margin-bottom: 2rem;">
    ← Înapoi la lista de produse
</a>

<div class="form-container">
    <h1 style="font-size: 2rem; margin-bottom: 2rem;">Editează Produs</h1>
    
    <form action="{{ route('admin.products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nume Produs *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="brand">Brand *</label>
            <input type="text" id="brand" name="brand" value="{{ old('brand', $product->brand) }}" required placeholder="Ex: Nike, Adidas, Puma">
            @error('brand')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="description">Descriere *</label>
            <textarea id="description" name="description" required>{{ old('description', $product->description) }}</textarea>
            @error('description')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="price">Preț (RON) *</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                @error('price')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="stock">Stoc (bucăți) *</label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                @error('stock')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="size">Mărime *</label>
                <input type="text" id="size" name="size" value="{{ old('size', $product->size) }}" required placeholder="Ex: 42, 39-44, M, L">
                @error('size')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="color">Culoare *</label>
                <input type="text" id="color" name="color" value="{{ old('color', $product->color) }}" required placeholder="Ex: Alb, Negru, Roșu">
                @error('color')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label for="category_id">Categorie *</label>
            <select id="category_id" name="category_id" required>
                <option value="">Selectează categoria</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="image_url">URL Imagine</label>
            <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $product->image_url) }}" placeholder="https://i.ytimg.com/vi/e6qM_k5WrFU/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLBv342YBSmcSNeoiBxWkoAu5b74eQ">
            <small>Introduceți URL-ul complet al imaginii produsului</small>
            @error('image_url')
                <span class="error-message">{{ $message }}</span>
            @enderror
            
            @if($product->image_url)
                <div class="current-image">
                    <strong>Imagine curentă:</strong><br>
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                </div>
            @endif
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn" style="flex: 1;">
                ✓ Actualizează Produsul
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="flex: 1; text-align: center;">
                Anulează
            </a>
        </div>
    </form>
    
    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e2e8f0;">
        <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" style="width: 100%;" onclick="return confirm('Ștergi definitiv acest produs? Această acțiune nu poate fi anulată!')">
                🗑️ Șterge Produsul
            </button>
        </form>
    </div>
</div>
@endsection
