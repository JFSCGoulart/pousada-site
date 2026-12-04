const site = {
  whatsapp: "5531990623186",
  phone: "+55 (31) 99062-3186",
  email: "contato@pousadasafira.com",
  address: "Rua das Safiras, 123 – Trancoso, BA",
  instagram: "https://instagram.com/pousadasafira",
  facebook: "https://facebook.com/pousadasafira"
};

const rooms = [
  {
    slug: "quarto-standard",
    name: "Quarto Standard",
    description: "Quarto aconchegante com vista para o jardim. Ideal para casais que buscam tranquilidade.",
    longDescription: "Nosso Quarto Standard oferece o equilíbrio perfeito entre conforto e simplicidade. Com cama confortável, ar-condicionado, TV e Wi-Fi gratuito, é a escolha ideal para descansar em um ambiente acolhedor.",
    price: 250,
    capacity: 2,
    amenities: ["Wi-Fi", "Ar-condicionado", "TV", "Frigobar", "Cofre digital", "Secador de cabelo"],
    photos: ["assets/images/room-standard.jpg", "assets/images/room-standard-2.jpg"]
  },
  {
    slug: "suite-luxo",
    name: "Suíte Luxo",
    description: "Suíte espaçosa com varanda privativa. Perfeita para ocasiões especiais.",
    longDescription: "A Suíte Luxo é uma acomodação espaçosa e confortável, com cama king size, varanda privativa e decoração acolhedora. Consulte nossa equipe sobre comodidades e disponibilidade.",
    price: 450,
    capacity: 2,
    amenities: ["Wi-Fi", "Ar-condicionado", "Smart TV", "Frigobar", "Varanda privativa", "Cama king size"],
    photos: ["assets/images/suite-luxo.jpg", "assets/images/garden.jpg"]
  },
  {
    slug: "quarto-familia",
    name: "Quarto Família",
    description: "Espaçoso, com camas para toda a família. Ideal para famílias com crianças.",
    longDescription: "Pensado para receber famílias com conforto, este quarto possui espaço amplo e comodidades para uma estadia agradável com crianças. Consulte nossa equipe para confirmar a configuração das camas e disponibilidade.",
    price: 380,
    capacity: 4,
    amenities: ["Wi-Fi", "Ar-condicionado", "Smart TV", "Frigobar", "Berço sob consulta", "Área de estar"],
    photos: ["assets/images/room-standard-2.jpg", "assets/images/room-family.jpg"]
  }
];

const galleryPhotos = [
  { src: "assets/images/pool.jpg", alt: "Piscina e área externa", category: "areas" },
  { src: "assets/images/garden.jpg", alt: "Jardim e varanda", category: "areas" },
  { src: "assets/images/room-standard.jpg", alt: "Quarto Standard", category: "quartos" },
  { src: "assets/images/suite-luxo.jpg", alt: "Quarto confortável", category: "quartos" },
  { src: "assets/images/breakfast.jpg", alt: "Café da manhã", category: "areas" },
  { src: "assets/images/room-family.jpg", alt: "Acomodação com varanda", category: "quartos" },
  { src: "assets/images/porch.jpg", alt: "Varanda dos quartos", category: "areas" },
  { src: "assets/images/breakfast-close.jpg", alt: "Café da manhã da pousada", category: "areas" },
  { src: "assets/images/room-standard-2.jpg", alt: "Quarto para família", category: "quartos" },
  { src: "assets/images/pool-breakfast.jpg", alt: "Café da manhã junto à piscina", category: "areas" }
];

const image = {
  home: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2070&q=80",
  room: "https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=2070&q=80",
  about: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=2070&q=80",
  gallery: "assets/images/pool.jpg",
  contact: "assets/images/porch.jpg"
};

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, character => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
  })[character]);
}

function whatsappLink(message) {
  return `https://wa.me/${site.whatsapp}?text=${encodeURIComponent(message)}`;
}

function formatPrice(price) {
  return new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(price);
}

function header() {
  const links = [
    ["index.html", "Início", "home"],
    ["quartos.html", "Quartos", "rooms"],
    ["galeria.html", "Galeria", "gallery"],
    ["sobre.html", "Sobre", "about"],
    ["contato.html", "Contato", "contact"]
  ];
  const current = document.body.dataset.page;
  return `<header class="site-header"><div class="container nav-wrap">
    <a class="brand" href="index.html"><span class="brand-mark">S</span><span>Pousada Safira</span></a>
    <button class="nav-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">☰</button>
    <nav class="nav-links" aria-label="Navegação principal">
      ${links.map(([href, label, page]) => `<a href="${href}"${page === current ? ' aria-current="page"' : ""}>${label}</a>`).join("")}
      <a class="button" href="${whatsappLink("Olá! Gostaria de consultar disponibilidade na Pousada Safira.")}" target="_blank" rel="noopener">Reservar no WhatsApp</a>
    </nav>
  </div></header>`;
}

function footer() {
  return `<footer class="site-footer"><div class="container">
    <div class="footer-grid">
      <div><h2>Pousada Safira</h2><p>Um refúgio de paz e tranquilidade, onde cada detalhe é pensado para sua melhor experiência.</p></div>
      <div><h3>Navegação</h3><p><a href="quartos.html">Acomodações</a></p><p><a href="galeria.html">Galeria</a></p><p><a href="sobre.html">A pousada</a></p><p><a href="contato.html">Contato</a></p></div>
      <div><h3>Fale conosco</h3><p><a href="${whatsappLink("Olá! Gostaria de falar com a Pousada Safira.")}" target="_blank" rel="noopener">WhatsApp: ${site.phone}</a></p><p><a href="mailto:${site.email}">${site.email}</a></p><p>${site.address}</p></div>
    </div>
    <div class="footer-bottom">&copy; ${new Date().getFullYear()} Pousada Safira. Todos os direitos reservados.</div>
  </div></footer>`;
}

function pageHero(title, subtitle, background) {
  return `<section class="hero page-hero" style="background-image:url('${background}')"><div class="hero-content"><h1>${title}</h1><p>${subtitle}</p></div></section>`;
}

function roomCard(room) {
  const photo = room.photos[0];
  const message = `Olá! Tenho interesse no *${room.name}* (${formatPrice(room.price)}/noite). Poderia verificar disponibilidade?`;
  return `<article class="card">
    <img class="card-image" src="${photo}" alt="${escapeHtml(room.name)}" loading="lazy">
    <div class="card-body"><h3>${escapeHtml(room.name)}</h3><p>${escapeHtml(room.description)}</p>
      <p class="price">${formatPrice(room.price)} <small>/ noite · até ${room.capacity} pessoas</small></p>
      <div class="card-actions"><a class="button button-outline" href="quarto.html?slug=${encodeURIComponent(room.slug)}">Ver detalhes</a><a class="button" href="${whatsappLink(message)}" target="_blank" rel="noopener">Reservar</a></div>
    </div>
  </article>`;
}

function homePage() {
  return `<section class="hero" style="background-image:url('${image.home}')"><div class="hero-content">
    <p class="eyebrow">Bem-vindo à</p><h1>Pousada Safira</h1><p>Onde o conforto encontra a natureza</p>
    <div class="hero-actions"><a class="button" href="${whatsappLink("Olá! Gostaria de consultar disponibilidade na Pousada Safira.")}" target="_blank" rel="noopener">Reservar pelo WhatsApp</a><a class="button button-outline" href="quartos.html">Conhecer os quartos</a></div>
  </div></section>
  <section class="section"><div class="container split"><div><p class="eyebrow">Sobre a pousada</p><h2>Um refúgio de paz e tranquilidade</h2><p>A Pousada Safira é o destino ideal para quem busca descanso e contato com a natureza. Nossos quartos foram preparados para oferecer conforto e uma experiência acolhedora.</p><a class="button button-outline" href="sobre.html">Conheça a pousada</a></div>
  <div class="photo-grid"><img src="assets/images/pool.jpg" alt="Piscina da pousada" loading="lazy"><img src="assets/images/room-standard.jpg" alt="Quarto da pousada" loading="lazy"></div></div></section>
  <section class="section section-white"><div class="container grid grid-4">
    <div class="feature"><span class="feature-icon">☕</span><h3>Café da manhã</h3><p>Produtos frescos para começar bem o dia.</p></div>
    <div class="feature"><span class="feature-icon">⌁</span><h3>Piscina</h3><p>Um espaço para relaxar e aproveitar.</p></div>
    <div class="feature"><span class="feature-icon">Wi</span><h3>Wi-Fi grátis</h3><p>Internet disponível nas acomodações.</p></div>
    <div class="feature"><span class="feature-icon">♡</span><h3>Bem-estar</h3><p>Atendimento acolhedor durante sua estadia.</p></div>
  </div></section>
  <section class="section"><div class="container"><div class="section-heading"><p class="eyebrow">Acomodações</p><h2>Nossos quartos</h2><p>Escolha uma acomodação e fale com nossa equipe para verificar disponibilidade.</p></div><div class="grid grid-3">${rooms.map(roomCard).join("")}</div><p class="centered"><a class="button button-outline" href="quartos.html">Ver todos os quartos</a></p></div></section>
  <section class="section section-white"><div class="container"><div class="section-heading"><p class="eyebrow">Nossa pousada</p><h2>Um lugar para descansar</h2></div><div class="grid grid-3"><img class="card" src="assets/images/porch.jpg" alt="Varanda dos quartos" loading="lazy"><img class="card" src="assets/images/pool.jpg" alt="Piscina" loading="lazy"><img class="card" src="assets/images/breakfast.jpg" alt="Café da manhã" loading="lazy"></div><p class="centered"><a class="button button-outline" href="galeria.html">Ver galeria completa</a></p></div></section>
  <section class="section section-card"><div class="container"><div class="section-heading"><p class="eyebrow">Depoimentos</p><h2>O que dizem nossos hóspedes</h2></div><div class="grid grid-3">
    <blockquote class="quote"><p class="quote-stars">★★★★★</p><p>“Atendimento impecável e quarto muito confortável. Com certeza voltarei!”</p><cite>Hóspede da pousada</cite></blockquote>
    <blockquote class="quote"><p class="quote-stars">★★★★★</p><p>“Localização excelente e uma experiência muito tranquila.”</p><cite>Hóspede da pousada</cite></blockquote>
    <blockquote class="quote"><p class="quote-stars">★★★★★</p><p>“Um lugar acolhedor para descansar e aproveitar a viagem.”</p><cite>Hóspede da pousada</cite></blockquote>
  </div></div></section>
  <section class="cta"><div class="container"><h2>Pronto para sua estadia?</h2><p>Entre em contato pelo WhatsApp e consulte a disponibilidade.</p><a class="button button-light" href="${whatsappLink("Olá! Gostaria de fazer uma reserva na Pousada Safira.")}" target="_blank" rel="noopener">Falar com a pousada</a></div></section>`;
}

function roomsPage() {
  return `${pageHero("Nossos quartos", "Escolha a acomodação ideal para sua estadia", image.room)}
  <section class="section"><div class="container"><div class="section-heading"><p>Conforto para descansar e aproveitar a viagem. Consulte nossa equipe para confirmar tarifas e disponibilidade.</p></div><div class="grid grid-3">${rooms.map(roomCard).join("")}</div></div></section>
  <section class="cta"><div class="container"><h2>Precisa de ajuda para escolher?</h2><p>Fale diretamente com nossa equipe pelo WhatsApp.</p><a class="button button-light" href="${whatsappLink("Olá! Gostaria de ajuda para escolher um quarto na Pousada Safira.")}" target="_blank" rel="noopener">Falar com a pousada</a></div></section>`;
}

function roomPage() {
  const slug = new URLSearchParams(window.location.search).get("slug");
  const room = rooms.find(item => item.slug === slug);
  if (!room) return `<section class="container not-found"><h1>Quarto não encontrado</h1><p>Confira nossas acomodações disponíveis.</p><a class="button" href="quartos.html">Ver quartos</a></section>`;

  const booking = whatsappLink(`Olá! Tenho interesse no *${room.name}* (${formatPrice(room.price)}/noite). Poderia verificar disponibilidade?`);
  const thumbnails = room.photos.map((photo, index) => `<button type="button" class="${index === 0 ? "active" : ""}" data-room-photo="${photo}" aria-label="Ver foto ${index + 1}"><img src="${photo}" alt="${escapeHtml(room.name)} - foto ${index + 1}"></button>`).join("");
  const related = rooms.filter(item => item.slug !== room.slug).map(roomCard).join("");
  document.title = `${room.name} - Pousada Safira`;
  return `<div class="container breadcrumbs"><a href="index.html">Início</a> / <a href="quartos.html">Quartos</a> / ${escapeHtml(room.name)}</div>
  <section class="section" style="padding-top:12px"><div class="container room-detail">
    <div><div class="panel"><img id="room-main-photo" class="room-main-image" src="${room.photos[0]}" alt="${escapeHtml(room.name)}"><div class="thumbs">${thumbnails}</div></div>
      <div class="panel" style="margin-top:22px"><h1>${escapeHtml(room.name)}</h1><p>Até ${room.capacity} pessoas · Wi-Fi · Café da manhã</p><h2>Sobre este quarto</h2><p>${escapeHtml(room.longDescription)}</p><h2>Comodidades</h2><div class="amenities">${room.amenities.map(item => `<span>${escapeHtml(item)}</span>`).join("")}</div></div>
      <div class="panel" style="margin-top:22px"><h3>Informações importantes</h3><p>Check-in a partir das 14h · Check-out até às 12h</p><p>Entre em contato para consultar condições e informações sobre animais de estimação.</p></div>
    </div>
    <aside class="panel booking-panel"><p>A partir de</p><p class="price" style="font-size:2rem">${formatPrice(room.price)} <small>/ noite</small></p><p>Capacidade: até ${room.capacity} hóspedes</p><p>Café da manhã: consulte condições</p><a class="button" href="${booking}" target="_blank" rel="noopener">Reservar pelo WhatsApp</a><a class="button button-outline" href="contato.html">Tirar dúvidas</a><p style="margin-top:18px"><a href="tel:${site.phone.replace(/\D/g, "")}">${site.phone}</a></p></aside>
  </div></section>
  <section class="section section-white"><div class="container"><div class="section-heading"><h2>Outros quartos</h2></div><div class="grid grid-3">${related}</div></div></section>`;
}

function galleryPage() {
  const cards = galleryPhotos.map((photo, index) => `<button class="gallery-item" type="button" data-category="${photo.category}" data-index="${index}" aria-label="Ampliar: ${escapeHtml(photo.alt)}"><img src="${photo.src}" alt="${escapeHtml(photo.alt)}" loading="lazy"><span class="gallery-caption">${escapeHtml(photo.alt)}</span></button>`).join("");
  return `${pageHero("Galeria", "Conheça cada detalhe da nossa pousada", image.gallery)}
  <section class="section"><div class="container"><div class="gallery-filters" aria-label="Filtrar fotos">
    <button class="filter-button active" type="button" data-filter="all">Todas</button><button class="filter-button" type="button" data-filter="quartos">Quartos</button><button class="filter-button" type="button" data-filter="areas">Áreas comuns</button>
  </div><div class="gallery-grid">${cards}</div></div></section>
  <div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="Visualização da foto"><button class="lightbox-close" type="button" aria-label="Fechar">×</button><button class="lightbox-prev" type="button" aria-label="Foto anterior">‹</button><img id="lightbox-image" src="" alt=""><button class="lightbox-next" type="button" aria-label="Próxima foto">›</button></div>
  <section class="cta"><div class="container"><h2>Gostou do que viu?</h2><p>Fale com nossa equipe e consulte sua estadia.</p><a class="button button-light" href="${whatsappLink("Olá! Vi a galeria da Pousada Safira e gostaria de saber sobre disponibilidade.")}" target="_blank" rel="noopener">Reservar pelo WhatsApp</a></div></section>`;
}

function aboutPage() {
  return `${pageHero("A pousada", "Um lugar para descansar e estar em contato com a natureza", image.about)}
  <section class="section"><div class="container split"><div><p class="eyebrow">Nossa história</p><h2>Um sonho que virou refúgio</h2><p>A Pousada Safira nasceu do sonho de criar um espaço onde descanso e natureza se encontram. Cada acomodação foi pensada para receber você com carinho e conforto.</p><p>Nossa missão é oferecer uma estadia acolhedora, valorizando a simplicidade e os momentos especiais.</p></div><img class="card-image" style="height:380px;border-radius:14px" src="assets/images/garden.jpg" alt="Jardim e varanda da pousada"></div></section>
  <section class="section section-white"><div class="container"><div class="section-heading"><p class="eyebrow">Nossos valores</p><h2>O que nos move</h2></div><div class="grid grid-3">
    <div class="feature"><span class="feature-icon">♡</span><h3>Acolhimento</h3><p>Atendimento atencioso e personalizado.</p></div><div class="feature"><span class="feature-icon">♧</span><h3>Natureza</h3><p>Um ambiente para desacelerar e aproveitar.</p></div><div class="feature"><span class="feature-icon">✦</span><h3>Conforto</h3><p>Cuidado nos detalhes para uma boa estadia.</p></div>
  </div></div></section>
  <section class="cta"><div class="container"><h2>Venha nos conhecer</h2><p>Fale conosco e planeje sua estadia na Pousada Safira.</p><a class="button button-light" href="${whatsappLink("Olá! Gostaria de saber mais sobre a Pousada Safira.")}" target="_blank" rel="noopener">Falar com a pousada</a></div></section>`;
}

function contactPage() {
  const message = "Olá! Gostaria de entrar em contato com a Pousada Safira.";
  return `${pageHero("Contato", "Estamos aqui para ajudar você", image.contact)}
  <section class="section"><div class="container grid grid-2"><div><p class="eyebrow">Fale conosco</p><h2>Estamos à disposição</h2><p>Tem alguma dúvida ou quer consultar uma reserva? Nossa equipe está pronta para atender você.</p>
    <a class="contact-card" href="${whatsappLink(message)}" target="_blank" rel="noopener"><span class="contact-icon">W</span><span><h3>WhatsApp</h3><p>Atendimento rápido · ${site.phone}</p></span></a>
    <a class="contact-card" href="tel:${site.phone.replace(/\D/g, "")}"><span class="contact-icon">T</span><span><h3>Telefone</h3><p>${site.phone}</p></span></a>
    <a class="contact-card" href="mailto:${site.email}"><span class="contact-icon">@</span><span><h3>E-mail</h3><p>${site.email}</p></span></a>
    <div class="contact-card"><span class="contact-icon">⌖</span><span><h3>Endereço</h3><p>${site.address}</p></span></div>
    <p><a href="${site.instagram}" target="_blank" rel="noopener">Instagram</a> · <a href="${site.facebook}" target="_blank" rel="noopener">Facebook</a></p>
  </div><div><iframe class="map-frame" title="Mapa de Trancoso, Bahia" src="https://maps.google.com/maps?q=Trancoso%2C%20BA&t=&z=13&ie=UTF8&iwloc=&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div></section>
  <section class="cta"><div class="container"><h2>Pronto para reservar?</h2><p>Fale agora com nossa equipe pelo WhatsApp e consulte a disponibilidade.</p><a class="button button-light" href="${whatsappLink("Olá! Gostaria de fazer uma reserva na Pousada Safira.")}" target="_blank" rel="noopener">Reservar agora</a></div></section>`;
}

document.getElementById("site-header").innerHTML = header();
document.getElementById("site-footer").innerHTML = footer();
const renderers = { home: homePage, rooms: roomsPage, room: roomPage, gallery: galleryPage, about: aboutPage, contact: contactPage };
const render = renderers[document.body.dataset.page];
if (render) document.getElementById("content").innerHTML = render();

document.querySelector(".nav-toggle").addEventListener("click", event => {
  const nav = document.querySelector(".nav-links");
  const isOpen = nav.classList.toggle("open");
  event.currentTarget.setAttribute("aria-expanded", String(isOpen));
  document.body.classList.toggle("menu-open", isOpen);
});

document.querySelectorAll("[data-room-photo]").forEach(button => {
  button.addEventListener("click", () => {
    document.getElementById("room-main-photo").src = button.dataset.roomPhoto;
    document.querySelectorAll("[data-room-photo]").forEach(item => item.classList.toggle("active", item === button));
  });
});

document.querySelectorAll("[data-filter]").forEach(button => {
  button.addEventListener("click", () => {
    document.querySelectorAll("[data-filter]").forEach(item => item.classList.toggle("active", item === button));
    document.querySelectorAll(".gallery-item").forEach(item => {
      item.hidden = button.dataset.filter !== "all" && item.dataset.category !== button.dataset.filter;
    });
  });
});

const lightbox = document.getElementById("lightbox");
if (lightbox) {
  let currentPhoto = 0;
  const lightboxImage = document.getElementById("lightbox-image");
  const showPhoto = index => {
    currentPhoto = (index + galleryPhotos.length) % galleryPhotos.length;
    lightboxImage.src = galleryPhotos[currentPhoto].src;
    lightboxImage.alt = galleryPhotos[currentPhoto].alt;
  };
  document.querySelectorAll(".gallery-item").forEach(button => button.addEventListener("click", () => {
    showPhoto(Number(button.dataset.index));
    lightbox.hidden = false;
    document.body.classList.add("menu-open");
  }));
  lightbox.querySelector(".lightbox-close").addEventListener("click", () => {
    lightbox.hidden = true;
    document.body.classList.remove("menu-open");
  });
  lightbox.querySelector(".lightbox-prev").addEventListener("click", () => showPhoto(currentPhoto - 1));
  lightbox.querySelector(".lightbox-next").addEventListener("click", () => showPhoto(currentPhoto + 1));
  lightbox.addEventListener("click", event => {
    if (event.target === lightbox) {
      lightbox.hidden = true;
      document.body.classList.remove("menu-open");
    }
  });
  document.addEventListener("keydown", event => {
    if (lightbox.hidden) return;
    if (event.key === "Escape") {
      lightbox.hidden = true;
      document.body.classList.remove("menu-open");
    }
    if (event.key === "ArrowRight") showPhoto(currentPhoto + 1);
    if (event.key === "ArrowLeft") showPhoto(currentPhoto - 1);
  });
}
