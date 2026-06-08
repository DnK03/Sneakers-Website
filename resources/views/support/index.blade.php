@extends('layouts.app')

@section('title', 'Suport')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-5">Support Center</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold">FAQ</h5>
                <p class="text-muted small">Find answers to common questions.</p>
                <a href="#faq" class="btn btn-dark btn-sm">View FAQs</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold">Returns</h5>
                <p class="text-muted small">Start a return or exchange.</p>
                <a href="#return" class="btn btn-dark btn-sm">Start Return</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold">Contact Us</h5>
                <p class="text-muted small">Get in touch with our support team.</p>
                <a href="mailto:contact@sneakersshop.ro" class="btn btn-dark btn-sm">Contact</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold mb-3">Trimite un mesaj</h4>
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Subiect</label>
                        <input class="form-control" name="subject" placeholder="Ex: Problemă la comandă">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mesaj</label>
                        <textarea class="form-control" name="message" rows="5" placeholder="Spune-ne mai multe..."></textarea>
                    </div>
                    <button class="btn btn-dark">Trimite</button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-3">
                <h6 class="fw-bold">Contact</h6>
                <p class="mb-0 small text-muted">Email: contact@sneakersshop.ro</p>
                <p class="mb-0 small text-muted">Telefon: +40 123 456 789</p>
            </div>

            <div class="card border-0 shadow-sm p-4">
                <h6 class="fw-bold">Program</h6>
                <p class="mb-0 small text-muted">Luni - Vineri: 9:00 - 18:00</p>
            </div>
        </div>
    </div>
</div>
@endsection