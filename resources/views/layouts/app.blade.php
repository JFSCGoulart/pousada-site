<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pousada Safira - Conforto e Natureza')</title>
    <meta name="description" content="@yield('description', 'Pousada Safira - Seu refúgio de paz e tranquilidade no litoral brasileiro.')">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', 'Pousada Safira')">
    <meta property="og:description" content="@yield('og_description', 'Seu refúgio de paz e tranquilidade.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Great+Vibes&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-background text-text">

    @php
        $whatsappNumber = env('WHATSAPP_NUMBER', '5511999999999');
        $defaultMessage = env('WHATSAPP_MESSAGE', 'Olá! Gostaria de saber mais sobre a Pousada Safira.');
        $defaultWhatsappLink = "https://wa.me/{$whatsappNumber}?text=" . urlencode($defaultMessage);
    @endphp

    <!-- Navigation -->
    <nav x-data="{ open: false, isScrolled: false }"
         x-init="window.addEventListener('scroll', () => { isScrolled = window.scrollY > 20 })"
         :class="{ 'bg-white/90 backdrop-blur-md shadow-md': isScrolled, 'bg-white/60 backdrop-blur-sm': !isScrolled }"
         class="fixed top-0 w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center flex-shrink-0">
                    <div class="logo-wrapper">
                        <div class="monogram">
                            <div class="letter-p">P</div>
                            <div class="letter-s">S</div>
                            <div class="safira-detail"></div>
                        </div>
                        <div class="brand">
                            <div class="brand-name">Pousada Safira</div>
                            <div class="divider"></div>
                        </div>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-text hover:text-primary transition font-medium">Home</a>
                    <a href="{{ route('rooms.index') }}" class="text-text hover:text-primary transition font-medium">Quartos</a>
                    <a href="{{ route('gallery') }}" class="text-text hover:text-primary transition font-medium">Galeria</a>
                    <a href="{{ route('about') }}" class="text-text hover:text-primary transition font-medium">Sobre</a>
                    <a href="{{ route('contact') }}" class="text-text hover:text-primary transition font-medium">Contato</a>
                </div>

                <!-- CTA WhatsApp -->
                <div class="hidden md:flex">
                    <a href="{{ $defaultWhatsappLink }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 bg-primary hover:bg-accent text-white px-5 py-2.5 rounded-full transition shadow-lg font-semibold">
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>Reservar</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button @click="open = !open" class="text-text focus:outline-none p-2">
                        <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Panel -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="md:hidden py-4 space-y-1 bg-white/95 backdrop-blur-md rounded-b-2xl shadow-lg">
                <a href="{{ route('home') }}" class="block px-4 py-3 text-text hover:bg-secondary/10 hover:text-primary transition">Home</a>
                <a href="{{ route('rooms.index') }}" class="block px-4 py-3 text-text hover:bg-secondary/10 hover:text-primary transition">Quartos</a>
                <a href="{{ route('gallery') }}" class="block px-4 py-3 text-text hover:bg-secondary/10 hover:text-primary transition">Galeria</a>
                <a href="{{ route('about') }}" class="block px-4 py-3 text-text hover:bg-secondary/10 hover:text-primary transition">Sobre</a>
                <a href="{{ route('contact') }}" class="block px-4 py-3 text-text hover:bg-secondary/10 hover:text-primary transition">Contato</a>
                <div class="px-4 pt-2">
                    <a href="{{ $defaultWhatsappLink }}" target="_blank" rel="noopener"
                       class="block text-center bg-primary hover:bg-accent text-white px-5 py-3 rounded-full transition font-semibold">
                        <i class="fab fa-whatsapp mr-2"></i> Reservar pelo WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary text-white py-16 mt-20">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div>
                    <h3 class="text-2xl font-serif mb-4">Pousada Safira</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Um refúgio de paz e tranquilidade, onde cada detalhe é pensado para sua melhor experiência.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-accent">Navegação</h4>
                    <ul class="space-y-2 text-sm text-white/80">
                        <li><a href="{{ route('rooms.index') }}" class="hover:text-accent transition">Acomodações</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-accent transition">Galeria</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-accent transition">A Pousada</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-accent transition">Contato</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-accent">Contato</h4>
                    <ul class="space-y-2 text-sm text-white/80">
                        <li><i class="fab fa-whatsapp w-5"></i> (11) 99999-9999</li>
                        <li><i class="fas fa-envelope w-5"></i> contato@pousadasafira.com.br</li>
                        <li><i class="fas fa-map-marker-alt w-5"></i> Trancoso, Bahia</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-accent">Siga-nos</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent transition flex items-center justify-center">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent transition flex items-center justify-center">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="{{ $defaultWhatsappLink }}" target="_blank" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent transition flex items-center justify-center">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/20 mt-10 pt-6 text-center text-white/60 text-sm">
                &copy; {{ date('Y') }} Pousada Safira. Todos os direitos reservados.
            </div>
        </div>
    </footer>
@stack('scripts')
</body>
</html>
