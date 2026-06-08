@extends('layouts.app')

@section('title', 'Coșul Meu')

@section('styles')
<style>
    .cart-container {
        background: white;
        padding: 2rem;
        border-radius: 10px;
    }
    
    .cart-item {
        display: grid;
        grid-template-columns: 150px 1fr auto;
        gap: 2rem;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        align-items: center;
    }
    
    .cart-item-image {
        width: 150px;
        height: 150px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }
    
    .cart-item-info h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    .cart-item-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.35rem;
    }

    .cart-meta-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        background: #f3f4f6;
        color: #111827;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .cart-meta-badge.size-badge {
        background: #229413;
        color: #fff;
    }
    
    .cart-item-actions {
        text-align: right;
    }
    
    .quantity-form {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        margin: 1rem 0;
    }
    
    .quantity-form input {
        width: 80px;
        padding: 0.5rem;
        border: 1px solid #cbd5e0;
        border-radius: 5px;
    }
    
    .cart-summary {
        background: #f7fafc;
        padding: 2rem;
        border-radius: 10px;
        margin-top: 2rem;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }
    
    .summary-total {
        font-size: 1.8rem;
        font-weight: bold;
        color: #2d3748;
        border-top: 2px solid #cbd5e0;
        padding-top: 1rem;
        margin-top: 1rem;
    }
</style>
@endsection

@section('content')
<h1 style="font-size: 2.5rem; margin-bottom: 2rem;">🛒 Coșul Meu</h1>

@if($cartItems->count() > 0)
<div class="cart-container">
    @foreach($cartItems as $item)
    <div class="cart-item">
        <div class="cart-item-image">
            @if($item->product->image_url)
                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
            @else
                👟
            @endif
        </div>
        
        <div class="cart-item-info">
            <div style="color: #667eea; font-weight: 600; text-transform: uppercase;">
                {{ $item->product->brand }}
            </div>
            <h3>{{ $item->product->name }}</h3>
            <div class="cart-item-meta">
                <span class="cart-meta-badge size-badge">EU {{ $item->product->size }}</span>
                <span class="cart-meta-badge">{{ $item->product->color }}</span>
                <span class="cart-meta-badge">{{ $item->product->category->name }}</span>
            </div>
            <p style="font-size: 1.3rem; font-weight: bold; margin-top: 0.5rem;">
                {{ number_format($item->product->price, 2) }} RON / buc
            </p>
            
            <form action="{{ route('cart.update', $item) }}" method="POST" class="quantity-form">
                @csrf
                @method('PATCH')
                <label>Cantitate:</label>
                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" required>
                <button type="submit" class="btn" style="padding: 0.5rem 1rem;">✓ Update</button>
            </form>
        </div>
        
        <div class="cart-item-actions">
            <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 1rem;">
                {{ number_format($item->quantity * $item->product->price, 2) }} RON
            </p>
            
            <form action="{{ route('cart.remove', $item) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Ștergi acest produs din coș?')">
                    × Elimină
                </button>
            </form>
        </div>
    </div>
    @endforeach
    
    <div class="cart-summary">
        <div class="summary-row summary-total">
            <span>Total:</span>
            <span>{{ number_format($total, 2) }} RON</span>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('products.index') }}" class="btn btn-secondary" style="flex: 1; text-align: center;">
                Continuă Cumpărăturile
            </a>
            
            <form action="{{ route('cart.clear') }}" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-secondary" style="width: 100%;" onclick="return confirm('Golești tot coșul?')">
                    Golește Coșul
                </button>
            </form>
            
            <a href="{{ route('orders.checkout') }}" class="btn" style="flex: 1; text-align: center; font-size: 1.1rem;">
                Finalizează Comanda →
            </a>
        </div>
    </div>
</div>
@else
<div style="background: white; padding: 4rem; border-radius: 10px; text-align: center;">
    <div style="font-size: 5rem; margin-bottom: 1rem;">🛒</div>
    <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Coșul tău este gol</h2>
    <p style="color: #718096; margin-bottom: 2rem;">Exporează produsele noastre și adaugă ceva în coș!</p>
    <a href="{{ route('products.index') }}" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem;">
        Exporează Produsele
    </a>
</div>
@endif
@endsection
