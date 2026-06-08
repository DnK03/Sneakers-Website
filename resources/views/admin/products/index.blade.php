@extends('layouts.app')

@section('title', 'Admin - Gestionare Produse')

@section('styles')
<style>
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    
    .products-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: #667eea;
        color: white;
    }
    
    th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
    }
    
    td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    tbody tr:hover {
        background: #f7fafc;
    }
    
    .product-image-small {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }
    
    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')
<div class="admin-header">
    <h1 style="font-size: 2.5rem;">⚙️ Admin - Gestionare Produse</h1>
    <a href="{{ route('admin.products.create') }}" class="btn" style="font-size: 1.1rem;">
        + Adaugă Produs Nou
    </a>
</div>

@if($products->count() > 0)
<div class="products-table">
    <table>
        <thead>
            <tr>
                <th>Imagine</th>
                <th>Nume</th>
                <th>Brand</th>
                <th>Categorie</th>
                <th>Preț</th>
                <th>Stoc</th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    <div class="product-image-small">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;">
                        @else
                            👟
                        @endif
                    </div>
                </td>
                <td>
                    <strong>{{ $product->name }}</strong>
                    <br>
                    <small style="color: #718096;">Mărime: {{ $product->size }} | {{ $product->color }}</small>
                </td>
                <td>{{ $product->brand }}</td>
                <td>{{ $product->category->name }}</td>
                <td style="font-weight: 600;">{{ number_format($product->price, 2) }} RON</td>
                <td>
                    <span style="color: {{ $product->stock > 10 ? '#48bb78' : ($product->stock > 0 ? '#f39c12' : '#e53e3e') }};">
                        {{ $product->stock }} buc
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm" target="_blank">
                            👁️ Vezi
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Ștergi acest produs?')">
                                🗑️ Șterge
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top: 2rem;">
    {{ $products->links() }}
</div>
@else
<div style="background: white; padding: 4rem; border-radius: 10px; text-align: center;">
    <p style="font-size: 1.2rem; color: #718096; margin-bottom: 2rem;">Nu există produse în baza de date.</p>
    <a href="{{ route('admin.products.create') }}" class="btn">
        + Adaugă Primul Produs
    </a>
</div>
@endif
@endsection
