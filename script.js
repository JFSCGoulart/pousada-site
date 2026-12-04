const menuButton = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

if (menuButton && navLinks) {
    menuButton.addEventListener("click", () => {
        const isOpen = menuButton.getAttribute("aria-expanded") === "true";
        menuButton.setAttribute("aria-expanded", String(!isOpen));
        menuButton.setAttribute("aria-label", isOpen ? "Abrir menu" : "Fechar menu");
        navLinks.classList.toggle("open", !isOpen);
    });

    navLinks.addEventListener("click", (event) => {
        if (event.target.closest("a")) {
            menuButton.setAttribute("aria-expanded", "false");
            menuButton.setAttribute("aria-label", "Abrir menu");
            navLinks.classList.remove("open");
        }
    });
}

document.querySelectorAll("[data-year]").forEach((element) => {
    element.textContent = new Date().getFullYear();
});

const revealElements = document.querySelectorAll(".reveal");
if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add("visible"));
}

const roomDetails = {
    "quarto-standard": {
        name: "Quarto Standard",
        description: "Nosso Quarto Standard oferece o equilíbrio perfeito entre conforto e simplicidade. A escolha ideal para casais que desejam descansar em um ambiente acolhedor e tranquilo, com vista para o jardim.",
        price: 250,
        capacity: 2,
        image: "https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1400&q=90",
        amenities: ["Wi-Fi", "Ar-condicionado", "TV", "Frigobar", "Cofre digital", "Secador de cabelo"]
    },
    "suite-luxo": {
        name: "Suíte Luxo",
        description: "A nossa acomodação mais sofisticada. Com varanda privativa, banheira de hidromassagem, cama king size e decoração especial, proporciona momentos inesquecíveis a dois.",
        price: 450,
        capacity: 2,
        image: "https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=90",
        amenities: ["Wi-Fi", "Ar-condicionado", "Smart TV", "Frigobar", "Banheira de hidromassagem", "Varanda privativa", "Cama king size", "Adega"]
    },
    "quarto-familia": {
        name: "Quarto Família",
        description: "Pensado para receber famílias com conforto, este quarto possui duas camas de casal, espaço amplo e todas as comodidades para uma estadia agradável com crianças.",
        price: 380,
        capacity: 4,
        image: "https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1400&q=90",
        amenities: ["Wi-Fi", "Ar-condicionado", "Smart TV", "Frigobar", "Berço disponível", "Área de estar", "Banheiro duplo"]
    }
};

const detailPage = document.querySelector("#room-detail");
if (detailPage) {
    const room = roomDetails[new URLSearchParams(window.location.search).get("quarto")];
    if (!room) {
        window.location.replace("quartos.html");
    } else {
        document.title = `${room.name} | Pousada Safira`;
        document.querySelector("#detail-name").textContent = room.name;
        document.querySelector("#detail-description").textContent = room.description;
        document.querySelector("#detail-image").src = room.image;
        document.querySelector("#detail-image").alt = room.name;
        document.querySelector("#detail-price").textContent = `R$ ${room.price.toLocaleString("pt-BR")}`;
        document.querySelector("#detail-capacity").textContent = `Acomoda até ${room.capacity} pessoas · Café da manhã incluso`;
        document.querySelector("#detail-amenities").innerHTML = room.amenities
            .map((amenity) => `<li>${amenity}</li>`)
            .join("");
        const message = encodeURIComponent(`Olá! Tenho interesse no ${room.name} (R$ ${room.price},00/noite). Poderia verificar disponibilidade?`);
        document.querySelector("#detail-book").href = `https://wa.me/5531990623186?text=${message}`;
    }
}

const filterButtons = document.querySelectorAll(".filter-button");
const galleryItems = [...document.querySelectorAll(".gallery-item")];
filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const filter = button.dataset.filter;
        filterButtons.forEach((item) => item.classList.toggle("active", item === button));
        galleryItems.forEach((item) => {
            item.hidden = filter !== "all" && item.dataset.category !== filter;
        });
    });
});

const lightbox = document.querySelector(".lightbox");
if (lightbox) {
    const lightboxImage = lightbox.querySelector("img");
    let activeImages = [];
    let activeIndex = 0;

    const showImage = (index) => {
        activeIndex = (index + activeImages.length) % activeImages.length;
        lightboxImage.src = activeImages[activeIndex].dataset.full;
        lightboxImage.alt = activeImages[activeIndex].querySelector("img").alt;
    };
    const closeLightbox = () => {
        lightbox.classList.remove("open");
        lightbox.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
    };

    galleryItems.forEach((item) => item.addEventListener("click", () => {
        activeImages = galleryItems.filter((image) => !image.hidden);
        showImage(activeImages.indexOf(item));
        lightbox.classList.add("open");
        lightbox.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
    }));
    lightbox.querySelector(".lightbox-close").addEventListener("click", closeLightbox);
    lightbox.querySelector(".lightbox-prev").addEventListener("click", () => showImage(activeIndex - 1));
    lightbox.querySelector(".lightbox-next").addEventListener("click", () => showImage(activeIndex + 1));
    lightbox.addEventListener("click", (event) => {
        if (event.target === lightbox) closeLightbox();
    });
    document.addEventListener("keydown", (event) => {
        if (!lightbox.classList.contains("open")) return;
        if (event.key === "Escape") closeLightbox();
        if (event.key === "ArrowRight") showImage(activeIndex + 1);
        if (event.key === "ArrowLeft") showImage(activeIndex - 1);
    });
}
