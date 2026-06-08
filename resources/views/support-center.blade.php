@extends('layouts.app')

@section('title', 'Suport')

@section('content')
<div class="support-page">
    <div class="page-header">
        <h1>Support Center</h1>
        <p class="section-subtitle">Aici găsești tot ce ai nevoie: întrebări frecvente, informații despre retururi și modalități de contact.</p>
    </div>

    <section class="page-section support-grid">
        <article class="support-card">
            <h2>FAQ</h2>
            <ul class="support-list">
                <li>Cum pot urmări o comandă?</li>
                <li>Cât durează livrarea?</li>
                <li>Pot returna un produs dacă nu-mi vine?</li>
            </ul>
            <p>Răspunsuri rapide la cele mai comune întrebări despre cumpărături și livrare.</p>
        </article>

        <article class="support-card">
            <h2>Returns</h2>
            <ul class="support-list">
                <li>Returnare gratuită în 14 zile.</li>
                <li>Produsele trebuie în stare originală.</li>
                <li>Contactează-ne pentru eticheta de returnare.</li>
            </ul>
            <p>Returnează ușor produsul dacă nu e ceea ce ți-ai dorit.</p>
        </article>

        <article class="support-card">
            <h2>Contact Us</h2>
            <p>Email: <a href="mailto:contact@sneakersshop.ro">contact@sneakersshop.ro</a></p>
            <p>Telefon: <a href="tel:+40123456789">+40 123 456 789</a></p>
            <p>Program: Luni - Vineri, 09:00 - 18:00</p>
        </article>
    </section>

    <section class="page-section">
        <div class="support-cta">
            <h2>Încă ai nevoie de ajutor?</h2>
            <p>Trimite-ne un mesaj și vei primi un răspuns rapid din partea echipei noastre.</p>
            <a href="mailto:contact@sneakersshop.ro" class="btn btn--secondary">Trimite un email</a>
        </div>
    </section>
</div>
@endsection
