@extends('layouts.app')
@section('content')
<div class="container py-5 text-center">
    <div class="card border-0 shadow-sm rounded-4 p-5 mx-auto" style="max-width: 600px;">
        <div class="display-1 mb-4">🎉</div>
        <h2 class="fw-bold mb-3">Comanda a fost plasată!</h2>
        <p class="text-muted mb-4">Îți mulțumim pentru comandă! Vei primi un email de confirmare în curând.</p>
        <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg rounded-pill px-5">
            Continuă Cumpărăturile
        </a>
    </div>
</div>
@endsection