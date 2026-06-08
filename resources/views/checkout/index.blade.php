@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-bag-check me-2"></i>Finalizează Comanda</h2>

    <div class="mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="step rounded-circle bg-dark text-white d-flex align-items-center justify-content-center" style="width:44px;height:44px;font-weight:800;">1</div>
            <div>
                <h6 class="mb-0">Detalii livrare</h6>
                <small class="text-muted">Introdu datele și metoda de plată</small>
            </div>
            <div class="ms-4 step rounded-circle bg-light text-muted d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-weight:700;">2</div>
            <div>
                <h6 class="mb-0">Confirmare</h6>
                <small class="text-muted">Verifică și plasează comanda</small>
            </div>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger rounded-4 mb-4">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
        @csrf
        <div class="row g-4">

            <!-- Stânga: Date Livrare + Plată -->
            <div class="col-lg-8">

                <!-- Date Personale -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-person me-2"></i>Date Personale</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Prenume *</label>
                            <input type="text" name="first_name" class="form-control rounded-3 @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" placeholder="Ion">
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nume *</label>
                            <input type="text" name="last_name" class="form-control rounded-3 @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" placeholder="Popescu">
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email *</label>
                            <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" placeholder="ion@email.com">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Telefon *</label>
                            <input type="text" name="phone" class="form-control rounded-3 @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="07XX XXX XXX">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <!-- Adresă Livrare -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt me-2"></i>Adresă Livrare</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Adresă *</label>
                            <input type="text" name="address" class="form-control rounded-3 @error('address') is-invalid @enderror" value="{{ old('address') }}" placeholder="Str. Exemplu, Nr. 10, Ap. 5">
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Oraș *</label>
                            <input type="text" name="city" class="form-control rounded-3 @error('city') is-invalid @enderror" value="{{ old('city') }}" placeholder="București">
                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Județ *</label>
                            <input type="text" name="county" class="form-control rounded-3 @error('county') is-invalid @enderror" value="{{ old('county') }}" placeholder="Ilfov">
                            @error('county')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Cod Poștal</label>
                            <input type="text" name="postal_code" class="form-control rounded-3" value="{{ old('postal_code') }}" placeholder="010101">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Observații (opțional)</label>
                            <textarea name="notes" class="form-control rounded-3" rows="2" placeholder="Ex: Sună înainte de livrare...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Metodă de Plată -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-credit-card me-2"></i>Metodă de Plată</h5>
                    <div class="row g-3">

                        <!-- Cash -->
                        <div class="col-md-6">
                            <div class="payment-option border rounded-4 p-3" id="option-cash" onclick="selectPayment('cash')">
                                <div class="d-flex align-items-center">
                                    <input type="radio" name="payment_method" value="cash" id="cash" class="me-3" required>
                                    <label for="cash" class="d-flex align-items-center mb-0" style="cursor:pointer;">
                                        <i class="bi bi-cash-coin fs-4 me-2 text-success"></i>
                                        <div>
                                            <p class="fw-bold mb-0">Ramburs (Cash)</p>
                                            <small class="text-muted">Plătești la livrare</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Card -->
                        <div class="col-md-6">
                            <div class="payment-option border rounded-4 p-3" id="option-card" onclick="selectPayment('card')">
                                <div class="d-flex align-items-center">
                                    <input type="radio" name="payment_method" value="card" id="card" class="me-3">
                                    <label for="card" class="d-flex align-items-center mb-0" style="cursor:pointer;">
                                        <i class="bi bi-credit-card fs-4 me-2 text-primary"></i>
                                        <div>
                                            <p class="fw-bold mb-0">Card Bancar</p>
                                            <small class="text-muted">Visa / Mastercard</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formular Card (Ascuns implicit) -->
                    <div id="card-details" class="mt-4 d-none">
                        <div class="bg-light rounded-4 p-4">
                            <h6 class="fw-bold mb-3"><i class="bi bi-lock me-2"></i>Date Card</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Număr Card</label>
                                    <input type="text" id="card_number" class="form-control rounded-3" placeholder="0000 0000 0000 0000" maxlength="19" oninput="formatCardNumber(this)">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Nume pe Card</label>
                                    <input type="text" id="card_name" class="form-control rounded-3" placeholder="ION POPESCU" style="text-transform: uppercase;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Data Expirării</label>
                                    <input type="text" id="card_expiry" class="form-control rounded-3" placeholder="MM/YY" maxlength="5" oninput="formatExpiry(this)">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">CVV</label>
                                    <div class="input-group">
                                        <input type="password" id="card_cvv" class="form-control rounded-start-3" placeholder="•••" maxlength="3">
                                        <span class="input-group-text bg-white" title="Cele 3 cifre de pe spatele cardului">
                                            <i class="bi bi-question-circle text-muted"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 d-flex align-items-center">
                                <i class="bi bi-shield-lock-fill text-success me-2"></i>
                                <small class="text-muted">Datele cardului sunt procesate securizat prin SSL 256-bit</small>
                            </div>
                            <!-- Iconițe carduri acceptate -->
                            <div class="mt-3 d-flex align-items-center gap-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/349/349221.png" height="28" class="opacity-75">
                                <img src="https://cdn-icons-png.flaticon.com/512/349/349230.png" height="28" class="opacity-75">
                                <img src="https://cdn-icons-png.flaticon.com/512/349/349228.png" height="28" class="opacity-75">
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Dreapta: Sumar Comandă -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4">Sumar Comandă</h5>

                    @foreach($cartItems as $item)
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-3 p-2 me-3 flex-shrink-0" style="width: 60px; height: 60px;">
                            <img src="{{ $item->product->image_url ?? 'https://via.placeholder.com/60?text=Sneaker' }}"
                                 class="img-fluid h-100 w-100" style="object-fit: contain;">
                        </div>
                        <div class="flex-grow-1">
                            <p class="fw-bold mb-0 small">{{ $item->product->name }}</p>
                            <small class="text-muted">{{ $item->product->brand }} × {{ $item->quantity }}</small>
                        </div>
                        <span class="fw-bold small ms-2">{{ number_format($item->product->price * $item->quantity, 2) }} RON</span>
                    </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">{{ number_format($total, 2) }} RON</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Livrare</span>
                        <span class="text-success fw-bold">GRATUIT</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5 fw-bold">Total</span>
                        <span class="h5 fw-bold text-primary">{{ number_format($total, 2) }} RON</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="bi bi-bag-check me-2"></i>Plasează Comanda
                    </button>

                    <div class="mt-4 text-center">
                        <p class="small text-muted mb-0"><i class="bi bi-shield-check me-1"></i>Plată securizată SSL</p>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<style>
    .payment-option {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .payment-option:hover {
        border-color: #1a1a1a !important;
        background-color: #f8f9fa;
    }
    .payment-option.active {
        border-color: #1a1a1a !important;
        background-color: #f8f9fa;
        box-shadow: 0 0 0 2px #1a1a1a;
    }
</style>

<script>
    function selectPayment(method) {
        // Resetăm toate opțiunile
        document.getElementById('option-cash').classList.remove('active');
        document.getElementById('option-card').classList.remove('active');

        // Activăm opțiunea selectată
        document.getElementById('option-' + method).classList.add('active');

        // Bifăm radio-ul corespunzător
        document.getElementById(method).checked = true;

        // Afișăm/Ascundem formularul de card
        const cardDetails = document.getElementById('card-details');
        if (method === 'card') {
            cardDetails.classList.remove('d-none');
        } else {
            cardDetails.classList.add('d-none');
        }
    }

    function formatCardNumber(input) {
        let value = input.value.replace(/\D/g, '');
        value = value.replace(/(.{4})/g, '$1 ').trim();
        input.value = value;
    }

    function formatExpiry(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2);
        }
        input.value = value;
    }
</script>

@endsection