@extends('layouts.app')

@section('title', 'Nossos Quartos - Pousada Safira')
@section('description', 'Conheça nossas acomodações e escolha o quarto perfeito para sua estadia.')

@section('content')

@php
    $whatsapp = config('pousada.whatsapp.number');
@endphp

<!-- ============ HERO DA PÁGINA ============ -->
<div class="relative h-72 flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative text-center text-white px-4">
        <h1 class="text-4xl md:text-5xl font-serif mb-2">Nossos Quartos</h1>
        <p class="text-lg text-white/90">Escolha a acomodação perfeita para sua estadia</p>
    </div>
</div>

<!-- ============ INTRODUÇÃO ============ -->
<div class="py-12 bg-background">
    <div class="container mx-auto px-4 text-center max-w-3xl">
        <p class="text-text leading-relaxed">
            Cada quarto da {{ config('pousada.name') }} foi pensado para oferecer o máximo de conforto e bem-estar.
            Todos incluem Wi-Fi gratuito, ar-condicionado e café da manhã incluso.
        </p>
    </div>
</div>

<!-- ============ LISTA DE QUARTOS ============ -->
<div class="py-12 pb-24 bg-background">
    <div class="container mx-auto px-4">

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($rooms as $room)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 group flex flex-col">
                <!-- Foto -->
                <div class="relative overflow-hidden">
                    <img src="{{ asset($room['photo']) }}"
                         alt="{{ $room['name'] }}"
                         class="w-full h-64 object-cover group-hover:scale-105 transition duration-500"
                         onerror="this.src='https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80'">

                    <!-- Badge de preço -->
                    <div class="absolute top-4 right-4 bg-primary text-white px-4 py-2 rounded-lg shadow-lg">
                        <span class="text-lg font-bold">R$ {{ number_format($room['price'], 0, ',', '.') }}</span>
                        <span class="text-xs">/noite</span>
                    </div>

                    <!-- Badge de capacidade -->
                    <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-sm text-text px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-users mr-1 text-primary"></i> {{ $room['capacity'] }} pessoas
                    </div>
                </div>

                <!-- Conteúdo -->
                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-xl font-serif text-primary mb-3">{{ $room['name'] }}</h3>
                    <p class="text-text-light text-sm mb-4 flex-grow">{{ $room['description'] }}</p>

                    <!-- Comodidades -->
                    <div class="mb-4">
                        <p class="text-xs font-semibold text-text-light uppercase tracking-wide mb-2">Comodidades</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($room['amenities'], 0, 4) as $amenity)
                                <span class="bg-card text-text px-2 py-1 rounded text-xs">
                                    <i class="fas fa-check text-primary mr-1"></i>{{ $amenity }}
                                </span>
                            @endforeach
                            @if(count($room['amenities']) > 4)
                                <span class="bg-card text-text-light px-2 py-1 rounded text-xs">
                                    +{{ count($room['amenities']) - 4 }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="flex gap-2 mt-auto">
                        <a href="{{ route('rooms.show', $room['slug']) }}"
                           class="flex-1 text-center border-2 border-primary text-primary hover:bg-primary hover:text-white py-2.5 rounded-md transition text-sm font-medium">
                            Detalhes
                        </a>
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode("Olá! Tenho interesse no *{$room['name']}* (R$ " . number_format($room['price'], 2, ',', '.') . "/noite). Poderia verificar disponibilidade?") }}"
                           target="_blank"
                           class="flex-1 text-center bg-primary hover:bg-accent text-white py-2.5 rounded-md transition text-sm font-medium">
                            <i class="fab fa-whatsapp mr-1"></i> Reservar
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

<!-- ============ CTA FINAL ============ -->
<div class="py-16 bg-card">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-serif text-primary mb-4">Não encontrou o que procura?</h2>
        <p class="text-text-light mb-6 max-w-xl mx-auto">
            Fale diretamente com nossa equipe pelo WhatsApp. Podemos ajudar você a escolher a melhor acomodação para sua necessidade.
        </p>
        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Gostaria de ajuda para escolher um quarto na Pousada Safira.') }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-primary hover:bg-accent text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
            <i class="fab fa-whatsapp text-xl"></i>
            Falar com a Pousada
        </a>
    </div>
</div>

@endsection
