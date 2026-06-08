@extends('layouts.app')

@section('title', 'Finalizează Comanda')

@section('styles')
<style>
    .checkout-container {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 2rem;
    }
    
    .checkout-form {
        background: white;
        padding: 2rem;
        border-radius: 10px;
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
    
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 5px;
        font-family: inherit;
        min-height: 120px;
    }
    
    .order-summary {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        height: fit-content;
        position: sticky;
        top: 2rem;
    }
    
    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .summary-total {
        font-size: 1.5rem;
        font-weight: bold;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px solid #cbd5e0;
    }
    
    @media (max-width: 968px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }
        
        .order-summary {
            position: static;
        }
    }
</style>
@endsection

@section('content')
<h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Finalizează Comanda</h1>

<div class="checkout-container">
    <div class="checkout-form">
        <h2 style="font-size: 1.8rem; margin-bottom: 1.5rem;">Detalii Livrare</h2>
        
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="shipping_address">Adresa de Livrare *</label>
                <textarea 
                    name="shipping_address" 
                    id="shipping_address" 
                    required
                    placeholder="Introdu adresa completă: stradă, număr, bloc, apartament, oraș, județ, cod poștal"
                >{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                    <span style="color: #e53e3e; font-size: 0.9rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <div style="background: #f7fafc; padding: 1.5rem; border-radius: 5px; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.2rem; margin-bottom: 1rem;">Informații Comandă</h3>
                <p style="color: #4a5568; margin-bottom: 0.5rem;">
                    <strong>Nume:</strong> {{ Auth::user()->name }}
                </p>
                <p style="color: #4a5568; margin-bottom: 0.5rem;">
                    <strong>Email:</strong> {{ Auth::user()->email }}
                </p>
                <p style="color: #718096; font-size: 0.9rem; margin-top: 1rem;">
                    Veți primi confir marea comenzii pe acest email.
                </p>
            </div>
            
            <div style="background: #edf2f7; padding: 1.5rem; border-radius: 5px; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">Metodă de Plată</h3>
                <p style="color: #4a5568;">💵 Ramburs la livrare</p>
                <p style="color: #718096; font-size: 0.9rem; margin-top: 0.5rem;">
                    Vei plăti cash sau cu cardul la primirea comenzii.
                </p>
            </div>
            
            <button type="submit" class="btn" style="width: 100%; font-size: 1.2rem; padding: 1rem;">
                Plasează Comanda
            </button>
        </form>
    </div>
    
    <div class="order-summary">
        <h2 style="font-size: 1.8rem; margin-bottom: 1.5rem;">Sumar Comandă</h2>
        
        @foreach($cartItems as $item)
        <div class="summary-item">
            <div>
                <div style="font-weight: 600;">{{ $item->product->name }}</div>
                <div style="color: #718096; font-size: 0.9rem;">
                    {{ $item->product->brand }} · EU {{ $item->product->size }} · {{ $item->product->color }}
                    <br>{{ $item->quantity }} × {{ number_format($item->product->price, 2) }} RON
                </div>
            </div>
            <div style="font-weight: 600;">
                {{ number_format($item->quantity * $item->product->price, 2) }} RON
            </div>
        </div>
        @endforeach
        
        <div class="summary-item" style="border-bottom: none;">
            <span>Livrare:</span>
            <span style="color: #48bb78; font-weight: 600;">GRATUITĂ</span>
        </div>
        
        <div class="summary-total">
            <div style="display: flex; justify-content: space-between;">
                <span>Total:</span>
                <span>{{ number_format($total, 2) }} RON</span>
            </div>
        </div>
        
        <div style="background: #f0fff4; padding: 1rem; border-radius: 5px; margin-top: 1.5rem;">
            <p style="color: #22543d; font-size: 0.9rem; margin: 0;">
                ✓ Livrare gratuită pentru comenzi peste 200 RON<br>
                ✓ Retur gratuit în 30 de zile
            </p>
        </div>
    </div>
</div>
@endsection
