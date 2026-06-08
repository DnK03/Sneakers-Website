@extends('layouts.app')

@section('title', 'Comenzile Mele')

@section('styles')
<style>
    .orders-container {
        background: white;
        padding: 2rem;
        border-radius: 10px;
    }
    
    .order-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .order-status {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .status-pending {
        background: #fef5e7;
        color: #f39c12;
    }
    
    .status-processing {
        background: #e3f2fd;
        color: #2196f3;
    }
    
    .status-shipped {
        background: #f3e5f5;
        color: #9c27b0;
    }
    
    .status-delivered {
        background: #e8f5e9;
        color: #4caf50;
    }
    
    .status-cancelled {
        background: #ffebee;
        color: #f44336;
    }
    
    .order-items {
        display: grid;
        gap: 1rem;
    }
    
    .order-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #f7fafc;
        border-radius: 5px;
    }
</style>
@endsection

@section('content')
<h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Comenzile Mele</h1>

@if($orders->count() > 0)
<div class="orders-container">
    @foreach($orders as $order)
    <div class="order-card">
        <div class="order-header">
            <div>
                <h3 style="font-size: 1.3rem; margin-bottom: 0.5rem;">Comanda #{{ $order->id }}</h3>
                <p style="color: #718096; font-size: 0.9rem;">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div style="text-align: right;">
                <div class="order-status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </div>
                <p style="font-size: 1.5rem; font-weight: bold; margin-top: 0.5rem;">
                    {{ number_format($order->total_price, 2) }} RON
                </p>
            </div>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <strong>Adresă de livrare:</strong>
            <p style="color: #4a5568; margin-top: 0.5rem;">{{ $order->shipping_address }}</p>
        </div>
        
        <div class="order-items">
            @foreach($order->orderItems as $item)
            <div class="order-item">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                    @if($item->product->image_url)
                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;">
                    @else
                        👟
                    @endif
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600;">{{ $item->product->name }}</div>
                    <div style="color: #718096; font-size: 0.9rem;">{{ $item->product->brand }}</div>
                    <div style="color: #4a5568; margin-top: 0.5rem;">
                        {{ $item->quantity }} x {{ number_format($item->price, 2) }} RON
                    </div>
                </div>
                <div style="font-weight: bold; font-size: 1.1rem;">
                    {{ number_format($item->quantity * $item->price, 2) }} RON
                </div>
            </div>
            @endforeach
        </div>
        
        <div style="text-align: right; margin-top: 1rem;">
            <a href="{{ route('orders.show', $order) }}" class="btn">
                Vezi Detalii Comandă
            </a>
        </div>
    </div>
    @endforeach
    
    <div style="margin-top: 2rem;">
        {{ $orders->links() }}
    </div>
</div>
@else
<div style="background: white; padding: 4rem; border-radius: 10px; text-align: center;">
    <div style="font-size: 5rem; margin-bottom: 1rem;">📦</div>
    <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Nu ai nicio comandă</h2>
    <p style="color: #718096; margin-bottom: 2rem;">Comandă acum și primește produsele tale favorite!</p>
    <a href="{{ route('products.index') }}" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem;">
        Exporează Produsele
    </a>
</div>
@endif
@endsection
