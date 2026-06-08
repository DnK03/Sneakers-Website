@extends('layouts.app')

@section('content')

<div class="container py-5">
    <h2 class="fw-bold mb-3">FAQ - Întrebări frecvente</h2>

    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                    Cum pot returna un produs?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Poți returna produsul în termen de 30 zile urmând instrucțiunile din politica de returnare.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                    Cât timp durează livrarea?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Livrarea standard durează de obicei 2-5 zile lucrătoare, în funcție de destinație.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
