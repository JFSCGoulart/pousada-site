@extends('layouts.app')

@section('title', $room['name'] . ' - Pousada Safira')
@section('description', Str::limit($room['description'], 155))
@section('og_title', $room['name'] . ' - Pousada Safira')
@section('og_description', $room['description'])
@section('og_image', asset($room['photo']))

@section('content')

@php
    $whatsapp = config('pousada.whatsapp.number');
    $bookingMessage = urlencode("Olá! Tenho interesse no *{$room['name']}* (R$ " . number_format($room['price'], 2, ',', '.') . "/noite). Poderia verificar disponibilidade?");
    $bookingLink = "https://wa.me/{$whatsapp}?text={$bookingMessage}";
@endphp

<!-- ============ BREADCRUMB ============ -->
<div class="bg-background pt-8 pb-4">
    <div class="container mx-auto px-4">
        <nav class="text-sm text-text-light">
            <a href="{{ route('home') }}" class="hover:text-primary transition">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('rooms.index') }}" class="hover:text-primary transition">Quartos</a>
            <span class="mx-2">/</span>
            <span class="text-primary font-medium">{{ $room['name'] }}</span>
        </nav>
    </div>
</div>

<!-- ============ CONTEÚDO PRINCIPAL ============ -->
<div class="py-8 pb-16 bg-background">
    <div class="container mx-auto px-4">

        <div class="grid lg:grid-cols-3 gap-8">

            <!-- ============ COLUNA ESQUERDA: GALERIA + INFO ============ -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Galeria Principal -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    @php
                        $photos = $room['photos'] ?? [$room['photo']];
                        $mainPhoto = $photos[0] ?? $room['photo'];
                    @endphp

                    <div class="relative">
                        <img id="mainPhoto"
                             src="{{ asset($mainPhoto) }}"
                             alt="{{ $room['name'] }}"
                             class="w-full h-96 md:h-[500px] object-cover transition duration-300"
                             onerror="this.src='https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80'">

                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-text px-4 py-2 rounded-full text-sm font-medium">
                            <i class="fas fa-users mr-1 text-primary"></i> Até {{ $room['capacity'] }} pessoas
                        </div>
                    </div>

                    <!-- Miniaturas (se houver mais de 1 foto) -->
                    @if(count($photos) > 1)
                    <div class="flex gap-2 p-4 overflow-x-auto bg-gray-50">
                        @foreach($photos as $index => $photo)
                            <button onclick="document.getElementById('mainPhoto').src='{{ asset($photo) }}'"
                                    class="flex-shrink-0 w-24 h-20 rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-primary' : 'border-transparent' }} hover:border-primary transition">
                                <img src="{{ asset($photo) }}"
                                     alt="Foto {{ $index + 1 }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=200&q=80'">
                            </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Descrição e Comodidades -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h1 class="text-3xl md:text-4xl font-serif text-primary mb-4">{{ $room['name'] }}</h1>

                    <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                        <span class="flex items-center text-text-light text-sm">
                            <i class="fas fa-users text-primary mr-2"></i>
                            Até {{ $room['capacity'] }} pessoas
                        </span>
                        <span class="flex items-center text-text-light text-sm">
                            <i class="fas fa-wifi text-primary mr-2"></i>
                            Wi-Fi gratuito
                        </span>
                        <span class="flex items-center text-text-light text-sm">
                            <i class="fas fa-coffee text-primary mr-2"></i>
                            Café incluso
                        </span>
                    </div>

                    <h2 class="text-xl font-semibold text-text mb-3">Sobre este quarto</h2>
                    <p class="text-text leading-relaxed mb-8">
                        {{ $room['long_description'] ?? $room['description'] }}
                    </p>

                    <h2 class="text-xl font-semibold text-text mb-4">Comodidades</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($room['amenities'] as $amenity)
                            <div class="flex items-center gap-2 text-text-light text-sm">
                                <i class="fas fa-check-circle text-primary"></i>
                                <span>{{ $amenity }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Informações importantes -->
                <div class="bg-card rounded-xl p-6">
                    <h3 class="font-semibold text-text mb-3 flex items-center gap-2">
                        <i class="fas fa-info-circle text-primary"></i>
                        Informações importantes
                    </h3>
                    <ul class="space-y-2 text-sm text-text-light">
                        <li><i class="fas fa-clock text-primary mr-2 w-4"></i> Check-in: a partir das 14h</li>
                        <li><i class="fas fa-clock text-primary mr-2 w-4"></i> Check-out: até às 12h</li>
                        <li><i class="fas fa-ban text-primary mr-2 w-4"></i> Não permitido fumar nos quartos</li>
                        <li><i class="fas fa-paw text-primary mr-2 w-4"></i> Animais de estimação: consulte condições</li>
                    </ul>
                </div>

            </div>

            <!-- ============ COLUNA DIREITA: RESERVA (STICKY) ============ -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">

                    <div class="text-center pb-6 border-b border-gray-200">
                        <p class="text-text-light text-sm mb-1">A partir de</p>
                        <p class="text-4xl font-bold text-primary">
                            R$ {{ number_format($room['price'], 2, ',', '.') }}
                        </p>
                        <p class="text-text-light text-sm">por noite</p>
                    </div>

                    <div class="py-6 space-y-3 text-sm">
                        <div class="flex justify-between text-text">
                            <span>Capacidade:</span>
                            <span class="font-semibold">{{ $room['capacity'] }} hóspedes</span>
                        </div>
                        <div class="flex justify-between text-text">
                            <span>Café da manhã:</span>
                            <span class="font-semibold text-green-600">Incluso</span>
                        </div>
                        <div class="flex justify-between text-text">
                            <span>Wi-Fi:</span>
                            <span class="font-semibold text-green-600">Gratuito</span>
                        </div>
                        <div class="flex justify-between text-text">
                            <span>Cancelamento:</span>
                            <span class="font-semibold">Consulte</span>
                        </div>
                    </div>

                    <a href="{{ $bookingLink }}"
                       target="_blank"
                       rel="noopener"
                       class="block w-full bg-primary hover:bg-accent text-white text-center font-semibold py-3 px-6 rounded-lg transition shadow-lg mb-3">
                        <i class="fab fa-whatsapp mr-2 text-lg"></i>
                        Reservar pelo WhatsApp
                    </a>

                    <a href="{{ route('contact') }}"
                       class="block w-full border-2 border-primary text-primary hover:bg-primary hover:text-white text-center font-semibold py-2.5 px-6 rounded-lg transition">
                        Tirar dúvidas
                    </a>

                    <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                        <p class="text-xs text-text-light mb-3">Prefere falar por telefone?</p>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', config('pousada.contact.phone')) }}"
                           class="text-primary font-semibold hover:text-accent transition">
                            <i class="fas fa-phone-alt mr-1"></i>
                            {{ config('pousada.contact.phone') }}
                        </a>
                    </div>

                    <div class="mt-4 bg-card rounded-lg p-4 text-xs text-text-light">
                        <p class="flex items-start gap-2">
                            <i class="fas fa-shield-alt text-primary mt-0.5"></i>
                            <span>Reserva 100% segura. Atendimento personalizado.</span>
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- ============ QUARTOS RELACIONADOS ============ -->
@php
    $otherRooms = collect(config('rooms.list'))->where('slug', '!=', $room['slug'])->take(3);
@endphp

@if($otherRooms->count() > 0)
<div class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Veja também</p>
            <h2 class="text-3xl md:text-4xl font-serif text-primary">Outros Quartos</h2>
            <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($otherRooms as $otherRoom)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset($otherRoom['photo']) }}"
                         alt="{{ $otherRoom['name'] }}"
                         class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                         onerror="this.src='https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80'">
                    <div class="absolute top-3 right-3 bg-primary text-white px-3 py-1 rounded-full text-sm font-bold">
                        R$ {{ number_format($otherRoom['price'], 0, ',', '.') }}
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-serif text-primary mb-2">{{ $otherRoom['name'] }}</h3>
                    <p class="text-text-light text-sm mb-3 line-clamp-2">{{ $otherRoom['description'] }}</p>
                    <a href="{{ route('rooms.show', $otherRoom['slug']) }}"
                       class="text-primary font-semibold text-sm hover:text-accent transition">
                        Ver detalhes <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- ============ CTA FINAL ============ -->
<div class="py-16 bg-card">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-serif text-primary mb-4">Pronto para reservar?</h2>
        <p class="text-text-light mb-6 max-w-xl mx-auto">
            Fale com nossa equipe pelo WhatsApp e garanta sua estadia na {{ config('pousada.name') }}.
        </p>
        <a href="{{ $bookingLink }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-primary hover:bg-accent text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
            <i class="fab fa-whatsapp text-xl"></i>
            Reservar Agora
        </a>
    </div>
</div>

@endsection
