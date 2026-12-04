@extends('layouts.app')

@section('title', 'Galeria - Pousada Safira')
@section('description', 'Confira as fotos da Pousada Safira: quartos, piscina, áreas comuns e muito mais.')

@section('content')

@php
    $whatsapp = config('pousada.whatsapp.number');

    // Lista de fotos da galeria (adicione/edite conforme suas fotos)
    $galleryPhotos = [
        ['src' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Fachada da pousada', 'category' => 'areas'],
        ['src' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Piscina', 'category' => 'areas'],
        ['src' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Quarto Standard', 'category' => 'quartos'],
        ['src' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Suíte Luxo', 'category' => 'quartos'],
        ['src' => 'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Café da manhã', 'category' => 'areas'],
        ['src' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Área externa', 'category' => 'areas'],
        ['src' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Varanda', 'category' => 'areas'],
        ['src' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Banheiro', 'category' => 'quartos'],
        ['src' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Quarto Família', 'category' => 'quartos'],
    ];
@endphp

<!-- ============ HERO ============ -->
<div class="relative h-72 flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative text-center text-white px-4">
        <h1 class="text-4xl md:text-5xl font-serif mb-2">Galeria</h1>
        <p class="text-lg text-white/90">Conheça cada detalhe da nossa pousada</p>
    </div>
</div>

<!-- ============ GALERIA ============ -->
<div class="py-16 md:py-24 bg-background" x-data="{ filter: 'all' }">
    <div class="container mx-auto px-4">

        <!-- Filtros -->
        <div class="flex justify-center gap-3 mb-10 flex-wrap">
            <button @click="filter = 'all'"
                    :class="filter === 'all' ? 'bg-primary text-white' : 'bg-white text-text hover:bg-gray-100'"
                    class="px-6 py-2 rounded-full text-sm font-medium transition shadow-sm">
                Todas
            </button>
            <button @click="filter = 'quartos'"
                    :class="filter === 'quartos' ? 'bg-primary text-white' : 'bg-white text-text hover:bg-gray-100'"
                    class="px-6 py-2 rounded-full text-sm font-medium transition shadow-sm">
                Quartos
            </button>
            <button @click="filter = 'areas'"
                    :class="filter === 'areas' ? 'bg-primary text-white' : 'bg-white text-text hover:bg-gray-100'"
                    class="px-6 py-2 rounded-full text-sm font-medium transition shadow-sm">
                Áreas Comuns
            </button>
        </div>

        <!-- Grid de fotos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($galleryPhotos as $index => $photo)
            <div x-show="filter === 'all' || filter === '{{ $photo['category'] }}'"
                 x-transition
                 class="group relative overflow-hidden rounded-xl shadow-lg cursor-pointer aspect-[4/3]"
                 onclick="openLightbox({{ $index }})">
                <img src="{{ $photo['src'] }}"
                     alt="{{ $photo['alt'] }}"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition duration-300 flex items-center justify-center">
                    <i class="fas fa-search-plus text-white text-3xl opacity-0 group-hover:opacity-100 transition duration-300"></i>
                </div>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                    <p class="text-white font-medium">{{ $photo['alt'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

<!-- ============ LIGHTBOX ============ -->
<div id="lightbox" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4">
    <button onclick="closeLightbox()" class="absolute top-6 right-6 text-white text-4xl hover:text-accent transition z-10">
        <i class="fas fa-times"></i>
    </button>
    <button onclick="prevPhoto()" class="absolute left-4 text-white text-4xl hover:text-accent transition z-10">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button onclick="nextPhoto()" class="absolute right-4 text-white text-4xl hover:text-accent transition z-10">
        <i class="fas fa-chevron-right"></i>
    </button>
    <img id="lightboxImg" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
</div>

<!-- ============ CTA ============ -->
<div class="py-16 bg-card">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-serif text-primary mb-4">Gostou do que viu?</h2>
        <p class="text-text-light mb-6 max-w-xl mx-auto">
            Reserve agora sua estadia e viva essa experiência pessoalmente.
        </p>
        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Vi a galeria da Pousada Safira e gostaria de saber sobre disponibilidade.') }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-primary hover:bg-accent text-white font-semibold py-3 px-8 rounded-full transition shadow-lg">
            <i class="fab fa-whatsapp text-xl"></i>
            Reservar pelo WhatsApp
        </a>
    </div>
</div>

@push('scripts')
<script>
    const photos = @json($galleryPhotos);
    let currentIndex = 0;

    function openLightbox(index) {
        currentIndex = index;
        document.getElementById('lightboxImg').src = photos[index].src;
        document.getElementById('lightboxImg').alt = photos[index].alt;
        document.getElementById('lightbox').classList.remove('hidden');
        document.getElementById('lightbox').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.getElementById('lightbox').classList.remove('flex');
        document.body.style.overflow = '';
    }

    function nextPhoto() {
        currentIndex = (currentIndex + 1) % photos.length;
        document.getElementById('lightboxImg').src = photos[currentIndex].src;
    }

    function prevPhoto() {
        currentIndex = (currentIndex - 1 + photos.length) % photos.length;
        document.getElementById('lightboxImg').src = photos[currentIndex].src;
    }

    // Fechar lightbox ao clicar fora
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });

    // Teclas de navegação
    document.addEventListener('keydown', function(e) {
        if (document.getElementById('lightbox').classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextPhoto();
        if (e.key === 'ArrowLeft') prevPhoto();
    });
</script>
@endpush

@endsection
