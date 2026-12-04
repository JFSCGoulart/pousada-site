@extends('layouts.app')

@section('title', 'A Pousada - Pousada Safira')
@section('description', 'Conheça a história e os valores da Pousada Safira. Um refúgio de paz e tranquilidade à beira-mar.')

@section('content')

@php
    $whatsapp = config('pousada.whatsapp.number');
@endphp

<!-- ============ HERO ============ -->
<div class="relative h-72 flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative text-center text-white px-4">
        <h1 class="text-4xl md:text-5xl font-serif mb-2">A Pousada</h1>
        <p class="text-lg text-white/90">Nossa história, nossos valores</p>
    </div>
</div>

<!-- ============ HISTÓRIA ============ -->
<div class="py-16 md:py-24 bg-background">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Nossa História</p>
                <h2 class="text-3xl md:text-4xl font-serif text-primary mb-6">Um sonho que virou refúgio</h2>
                <p class="text-text leading-relaxed mb-4">
                    A {{ config('pousada.name') }} nasceu do sonho de criar um espaço onde o descanso e a natureza se encontram. Fundada em 2015, nossa pousada cresceu mantendo o cuidado artesanal em cada detalhe.
                </p>
                <p class="text-text leading-relaxed mb-4">
                    Cada quarto foi projetado para receber você com o mesmo carinho que recebemos nossos primeiros hóspedes. Aqui, o tempo passa mais devagar, o café da manhã é servido com calma, e cada canto convida à contemplação.
                </p>
                <p class="text-text leading-relaxed">
                    Nossa missão é simples: oferecer uma experiência inesquecível, onde o luxo está na simplicidade e o aconchego é a regra.
                </p>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80"
                     alt="Pousada Safira"
                     class="rounded-lg shadow-xl">
            </div>
        </div>
    </div>
</div>

<!-- ============ VALORES ============ -->
<div class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Nossos Valores</p>
            <h2 class="text-3xl md:text-4xl font-serif text-primary">O que nos move</h2>
            <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-text mb-2">Acolhimento</h3>
                <p class="text-text-light text-sm leading-relaxed">
                    Recebemos cada hóspede como parte da família, com atenção personalizada em cada detalhe.
                </p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-text mb-2">Sustentabilidade</h3>
                <p class="text-text-light text-sm leading-relaxed">
                    Respeitamos a natureza, usando práticas sustentáveis e valorizando produtos locais.
                </p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gem text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-text mb-2">Excelência</h3>
                <p class="text-text-light text-sm leading-relaxed">
                    Buscamos a perfeição em cada experiência, do café da manhã ao serviço de quarto.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ============ A POUSADA EM NÚMEROS ============ -->
<div class="py-16 bg-card">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center max-w-4xl mx-auto">
            <div>
                <p class="text-4xl md:text-5xl font-bold text-primary mb-2">10+</p>
                <p class="text-text-light text-sm">Anos de história</p>
            </div>
            <div>
                <p class="text-4xl md:text-5xl font-bold text-primary mb-2">7</p>
                <p class="text-text-light text-sm">Quartos exclusivos</p>
            </div>
            <div>
                <p class="text-4xl md:text-5xl font-bold text-primary mb-2">4.9</p>
                <p class="text-text-light text-sm">Avaliação média</p>
            </div>
            <div>
                <p class="text-4xl md:text-5xl font-bold text-primary mb-2">2000+</p>
                <p class="text-text-light text-sm">Hóspedes felizes</p>
            </div>
        </div>
    </div>
</div>

<!-- ============ CTA ============ -->
<div class="py-16 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-serif mb-4">Venha nos conhecer</h2>
        <p class="text-white/90 mb-6 max-w-xl mx-auto">
            Agende sua estadia e descubra por que a {{ config('pousada.name') }} é um dos destinos mais procurados.
        </p>
        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Gostaria de saber mais sobre a Pousada Safira.') }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-white text-primary hover:bg-accent hover:text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
            <i class="fab fa-whatsapp text-xl"></i>
            Falar com a Pousada
        </a>
    </div>
</div>

@endsection
