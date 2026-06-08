@extends('layouts.app')

@section('title', 'Acasă')

@section('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4rem 2rem;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    .hero p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
    }
    
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    
    .category-card {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    .product-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
    }
    
    .product-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
    }
    
    .product-content {
        padding: 1.5rem;
    }
    
    .product-brand {
        color: #667eea;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
    }
    
    .product-name {
        font-size: 1.2rem;
        font-weight: 600;
        margin: 0.5rem 0;
    }
    
    .product-price {
        font-size: 1.5rem;
        color: #2d3748;
        font-weight: bold;
        margin: 0.5rem 0;
    }
    
    .product-stock {
        color: #48bb78;
        font-size: 0.9rem;
    }
    
    .product-stock.out {
        color: #e53e3e;
    }
</style>
@endsection

@section('content')
<div class="hero">
    <h1>👟 Bun venit la Sneakers Shop!</h1>
    <p>Descoperi cei mai cool adidași din brandurile premium</p>
    <a href="{{ route('products.index') }}" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem;">
        Exporează Produsele
    </a>
</div>

@if($categories->count() > 0)
<section>
    <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">Categorii Populare</h2>
    <div class="categories-grid">
        @foreach($categories as $category)
        <div class="category-card">
            <h3 style="font-size: 1.3rem; color: #667eea;">{{ $category->name }}</h3>
            <p style="color: #718096; margin: 0.5rem 0;">{{ $category->products_count }} produse</p>
            <a href="{{ route('categories.show', $category) }}" class="btn" style="margin-top: 1rem;">
                Vezi Produsele
            </a>
        </div>
        @endforeach
    </div>
</section>
@endif

<section style="margin-top: 3rem;">
    <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">Produse Recente</h2>
    
    @if($featuredProducts->count() > 0)
    <div class="products-grid">
        @foreach($featuredProducts as $product)
        <div class="product-card">
            <div class="product-image">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    👟
                @endif
            </div>
            
            <div class="product-content">
                <div class="product-brand">{{ $product->brand }}</div>
                <h3 class="product-name">{{ $product->name }}</h3>
                <p style="color: #718096; font-size: 0.9rem; margin: 0.5rem 0;">{{ $product->category->name }}</p>
                <div class="product-price">{{ number_format($product->price, 2) }} RON</div>
                <div class="product-stock {{ $product->stock > 0 ? '' : 'out' }}">
                    {{ $product->stock > 0 ? 'In stoc' : 'Stoc epuizat' }}
                </div>
                <a href="{{ route('products.show', $product) }}" class="btn" style="width: 100%; margin-top: 1rem; text-align: center;">
                    Vezi Detalii
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p style="text-align: center; padding: 3rem; background: white; border-radius: 10px;">
        Nu există produse disponibile momentan.
    </p>
    @endif
</section>
@endsection
