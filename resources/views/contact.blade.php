@extends('layouts.app')

@section('title', 'Contato - Pousada Safira')
@section('description', 'Entre em contato com a Pousada Safira. Fale conosco pelo WhatsApp, telefone ou e-mail.')

@section('content')

@php
    $whatsapp = config('pousada.whatsapp.number');
    $whatsappMessage = urlencode('Olá! Gostaria de entrar em contato com a Pousada Safira.');
@endphp

<!-- ============ HERO ============ -->
<div class="relative h-72 flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative text-center text-white px-4">
        <h1 class="text-4xl md:text-5xl font-serif mb-2">Contato</h1>
        <p class="text-lg text-white/90">Estamos aqui para ajudá-lo</p>
    </div>
</div>

<!-- ============ CONTATO ============ -->
<div class="py-16 md:py-24 bg-background">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="grid md:grid-cols-2 gap-12">

            <!-- Informações de contato -->
            <div>
                <p class="text-accent uppercase tracking-widest text-sm mb-2 font-medium">Fale conosco</p>
                <h2 class="text-3xl md:text-4xl font-serif text-primary mb-6">Estamos à disposição</h2>
                <p class="text-text leading-relaxed mb-8">
                    Tem alguma dúvida, sugestão ou quer fazer uma reserva? Nossa equipe está pronta para atendê-lo da melhor forma possível.
                </p>

                <div class="space-y-6">
                    <!-- WhatsApp (destaque) -->
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ $whatsappMessage }}"
                       target="_blank"
                       class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-md hover:shadow-lg transition group">
                        <div class="w-12 h-12 bg-green-500 text-white rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-text">WhatsApp</h3>
                            <p class="text-text-light text-sm">Atendimento rápido</p>
                            <p class="text-primary font-medium mt-1">{{ config('pousada.contact.phone') }}</p>
                        </div>
                    </a>

                    <!-- Telefone -->
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', config('pousada.contact.phone')) }}"
                       class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-md hover:shadow-lg transition group">
                        <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition">
                            <i class="fas fa-phone-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-text">Telefone</h3>
                            <p class="text-text-light text-sm">Seg a Dom, 8h às 22h</p>
                            <p class="text-primary font-medium mt-1">{{ config('pousada.contact.phone') }}</p>
                        </div>
                    </a>

                    <!-- E-mail -->
                    <a href="mailto:{{ config('pousada.contact.email') }}"
                       class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-md hover:shadow-lg transition group">
                        <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-text">E-mail</h3>
                            <p class="text-text-light text-sm">Resposta em até 24h</p>
                            <p class="text-primary font-medium mt-1">{{ config('pousada.contact.email') }}</p>
                        </div>
                    </a>

                    <!-- Endereço -->
                    <div class="flex items-start gap-4 p-4 bg-white rounded-xl shadow-md">
                        <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-text">Endereço</h3>
                            <p class="text-text-light text-sm mt-1">{{ config('pousada.contact.address') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Redes sociais -->
                <div class="mt-8">
                    <p class="text-text-light text-sm mb-3">Siga-nos nas redes sociais:</p>
                    <div class="flex gap-3">
                        <a href="{{ config('pousada.social.instagram') }}"
                           target="_blank"
                           class="w-12 h-12 bg-primary hover:bg-accent text-white rounded-full flex items-center justify-center transition">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="{{ config('pousada.social.facebook') }}"
                           target="_blank"
                           class="w-12 h-12 bg-primary hover:bg-accent text-white rounded-full flex items-center justify-center transition">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="https://wa.me/{{ $whatsapp }}"
                           target="_blank"
                           class="w-12 h-12 bg-primary hover:bg-accent text-white rounded-full flex items-center justify-center transition">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mapa -->
            <div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden h-full min-h-[500px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3821.4704917!2d-39.0862!3d-16.5897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zVHJhbmNvc28sIEJB!5e0!3m2!1spt-BR!2sbr!4v1234567890"
                        width="100%"
                        height="100%"
                        style="border:0; min-height: 500px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ============ CTA FINAL ============ -->
<div class="py-16 bg-primary text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-serif mb-4">Pronto para reservar?</h2>
        <p class="text-white/90 mb-6 max-w-xl mx-auto">
            Fale agora com nossa equipe pelo WhatsApp e garanta sua estadia.
        </p>
        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Gostaria de fazer uma reserva na Pousada Safira.') }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-white text-primary hover:bg-accent hover:text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
            <i class="fab fa-whatsapp text-xl"></i>
            Reservar Agora
        </a>
    </div>
</div>

@endsection
