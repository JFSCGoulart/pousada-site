@extends('layouts.app')

@section('title', 'Pousada Safira - Conforto e Natureza')
@section('description', 'Um refúgio de paz e tranquilidade à beira-mar. Reserve sua estadia pelo WhatsApp.')

@section('content')

@php
    $whatsapp = config('pousada.whatsapp.number');
    $rooms = config('rooms.list');
@endphp

<!-- ============ HERO ============ -->
<div class="relative h-screen flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>
    <div class="relative text-center text-white px-4 max-w-3xl">
        <p class="text-accent uppercase tracking-widest text-sm mb-4 font-medium">Bem-vindo à</p>
        <h1 class="text-5xl md:text-7xl font-serif mb-4">{{ config('pousada.name') }}</h1>
        <p class="text-xl md:text-2xl mb-8 font-light">{{ config('pousada.slogan') }}</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Gostaria de consultar disponibilidade na Pousada Safira.') }}"
               target="_blank"
               class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-accent text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
                <i class="fab fa-whatsapp text-xl"></i>
                Reservar pelo WhatsApp
            </a>
            <a href="{{ route('rooms.index') }}"
               class="inline-flex items-center justify-center gap-2 border-2 border-white hover:bg-white hover:text-text text-white font-semibold py-3 px-8 rounded-full transition">
                Conhecer os Quartos
            </a>
        </div>
    </div>
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white/70 animate-bounce">
        <i class="fas fa-chevron-down text-2xl"></i>
    </div>
</div>

<!-- ============ SOBRE / DIFERENCIAIS ============ -->
<div class="py-16 md:py-24 bg-background">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="order-2 md:order-1">
                <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Sobre a Pousada</p>
                <h2 class="text-3xl md:text-4xl font-serif text-primary mb-6">Um refúgio à beira-mar</h2>
                <p class="text-text leading-relaxed mb-4">
                    A {{ config('pousada.name') }} é o destino ideal para quem busca tranquilidade e contato com a natureza. Localizada em uma das áreas mais bonitas do litoral brasileiro, oferecemos uma experiência única de hospitalidade.
                </p>
                <p class="text-text leading-relaxed mb-6">
                    Nossos quartos foram projetados para garantir o máximo de bem-estar, com vista para o mar ou para a mata nativa. Venha viver momentos inesquecíveis conosco.
                </p>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-primary font-semibold hover:text-accent transition">
                    Conheça nossa história <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="order-1 md:order-2 grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80"
                     alt="Piscina" class="rounded-lg shadow-lg h-64 w-full object-cover">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80"
                     alt="Quarto" class="rounded-lg shadow-lg h-64 w-full object-cover mt-8">
            </div>
        </div>
    </div>
</div>

<!-- ============ DIFERENCIAIS ============ -->
<div class="py-16 bg-card">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div>
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-utensils text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-text mb-2">Café da Manhã</h3>
                <p class="text-text-light text-sm">Produtos frescos e regionais todos os dias.</p>
            </div>
            <div>
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-swimmer text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-text mb-2">Piscina Aquecida</h3>
                <p class="text-text-light text-sm">Relaxe o ano todo em nossa piscina.</p>
            </div>
            <div>
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-wifi text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-text mb-2">Wi-Fi Grátis</h3>
                <p class="text-text-light text-sm">Internet rápida em todas as áreas.</p>
            </div>
            <div>
                <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-concierge-bell text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-text mb-2">Atendimento 24h</h3>
                <p class="text-text-light text-sm">Sempre prontos para atendê-lo.</p>
            </div>
        </div>
    </div>
</div>

<!-- ============ QUARTOS EM DESTAQUE ============ -->
<div class="py-16 md:py-24 bg-background">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Acomodações</p>
            <h2 class="text-3xl md:text-4xl font-serif text-primary">Nossos Quartos</h2>
            <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
            <p class="text-text-light mt-4 max-w-2xl mx-auto">Escolha o quarto perfeito para sua estadia e entre em contato pelo WhatsApp para verificar disponibilidade.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($rooms as $room)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset($room['photo']) }}"
                         alt="{{ $room['name'] }}"
                         class="w-full h-56 object-cover group-hover:scale-105 transition duration-500"
                         onerror="this.src='https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80'">
                    <span class="absolute top-4 right-4 bg-accent text-white px-3 py-1 rounded-full text-xs font-semibold">
                        <i class="fas fa-users mr-1"></i> {{ $room['capacity'] }} pessoas
                    </span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-serif text-primary mb-2">{{ $room['name'] }}</h3>
                    <p class="text-text-light text-sm mb-4 line-clamp-2">{{ $room['description'] }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <span class="text-2xl font-bold text-primary">R$ {{ number_format($room['price'], 2, ',', '.') }}</span>
                            <span class="text-text-light text-sm">/noite</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('rooms.show', $room['slug']) }}"
                           class="flex-1 text-center border border-primary text-primary hover:bg-primary hover:text-white py-2 rounded-md transition text-sm font-medium">
                            Ver detalhes
                        </a>
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode("Olá! Tenho interesse no *{$room['name']}* (R$ " . number_format($room['price'], 2, ',', '.') . "/noite). Poderia me informar disponibilidade?") }}"
                           target="_blank"
                           class="flex-1 text-center bg-primary hover:bg-accent text-white py-2 rounded-md transition text-sm font-medium">
                            <i class="fab fa-whatsapp mr-1"></i> Reservar
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('rooms.index') }}"
               class="inline-flex items-center gap-2 border border-primary text-primary hover:bg-primary hover:text-white py-3 px-8 rounded-full transition font-medium">
                Ver todos os quartos <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- ============ GALERIA PREVIEW ============ -->
<div class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Nossa Pousada</p>
            <h2 class="text-3xl md:text-4xl font-serif text-primary">Galeria</h2>
            <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="overflow-hidden rounded-lg">
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80"
                     alt="Piscina" class="w-full h-48 object-cover hover:scale-110 transition duration-500 cursor-pointer">
            </div>
            <div class="overflow-hidden rounded-lg">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80"
                     alt="Quarto" class="w-full h-48 object-cover hover:scale-110 transition duration-500 cursor-pointer">
            </div>
            <div class="overflow-hidden rounded-lg">
                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=600&q=80"
                     alt="Suíte" class="w-full h-48 object-cover hover:scale-110 transition duration-500 cursor-pointer">
            </div>
            <div class="overflow-hidden rounded-lg">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80"
                     alt="Fachada" class="w-full h-48 object-cover hover:scale-110 transition duration-500 cursor-pointer">
            </div>
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('gallery') }}"
               class="inline-flex items-center gap-2 text-primary font-semibold hover:text-accent transition">
                Ver galeria completa <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- ============ DEPOIMENTOS ============ -->
<div class="py-16 md:py-24 bg-card">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Depoimentos</p>
            <h2 class="text-3xl md:text-4xl font-serif text-primary">O que dizem nossos hóspedes</h2>
            <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="text-accent mb-4">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-text italic mb-4">"Atendimento impecável, quarto muito confortável. Com certeza voltarei!"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">M</div>
                    <div>
                        <p class="font-semibold text-text text-sm">Maria Silva</p>
                        <p class="text-text-light text-xs">São Paulo - SP</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="text-accent mb-4">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-text italic mb-4">"Localização excelente, café da manhã delicioso. Recomendo a todos."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">J</div>
                    <div>
                        <p class="font-semibold text-text text-sm">João Souza</p>
                        <p class="text-text-light text-xs">Rio de Janeiro - RJ</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="text-accent mb-4">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-text italic mb-4">"Uma experiência única de tranquilidade e conforto. Superou expectativas!"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold">A</div>
                    <div>
                        <p class="font-semibold text-text text-sm">Ana Oliveira</p>
                        <p class="text-text-light text-xs">Belo Horizonte - MG</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============ CTA FINAL ============ -->
<div class="relative py-24 bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-primary/80"></div>
    <div class="relative container mx-auto px-4 text-center text-white">
        <h2 class="text-3xl md:text-4xl font-serif mb-4">Pronto para sua estadia?</h2>
        <p class="text-lg mb-8 text-white/90 max-w-xl mx-auto">Entre em contato pelo WhatsApp e verifique disponibilidade agora mesmo.</p>
        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Gostaria de fazer uma reserva na Pousada Safira.') }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-white text-primary hover:bg-accent hover:text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
            <i class="fab fa-whatsapp text-xl"></i>
            Falar com a Pousada
        </a>
    </div>
</div>

@endsection
