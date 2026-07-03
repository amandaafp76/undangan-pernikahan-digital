document.addEventListener("DOMContentLoaded", function () {

    // =======================
    // OPEN INVITATION
    // =======================

    const button = document.getElementById("openInvitation");
    const music = document.getElementById("music");
    const bottomNav = document.getElementById("bottomNav");
    const cover = document.querySelector(".cover");

    if (button) {

        button.addEventListener("click", function () {

            bottomNav.classList.add("show");

    // Hilangkan cover
    document.querySelector(".cover").style.display = "none";

    // Tampilkan isi undangan
    document.getElementById("mainContent").style.display = "block";

    // Scroll ke atas isi undangan
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

    // Tampilkan navbar
    document.querySelector(".bottom-nav").classList.add("show");

    // Putar musik
    music.play().catch(() => {
        console.log("Autoplay dicegah browser");
    });

});

    }


    // =======================
    // COUNTDOWN
    // =======================

    const weddingDate = new Date("November 19, 2026 08:00:00").getTime();

    const timer = setInterval(function () {

        const now = new Date().getTime();

        const distance = weddingDate - now;

        // Jika waktu telah habis
        if (distance < 0) {

            clearInterval(timer);

            document.getElementById("days").innerHTML = "0";
            document.getElementById("hours").innerHTML = "0";
            document.getElementById("minutes").innerHTML = "0";
            document.getElementById("seconds").innerHTML = "0";

            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));

        const hours = Math.floor(
            (distance % (1000 * 60 * 60 * 24))
            / (1000 * 60 * 60)
        );

        const minutes = Math.floor(
            (distance % (1000 * 60 * 60))
            / (1000 * 60)
        );

        const seconds = Math.floor(
            (distance % (1000 * 60))
            / 1000
        );

        document.getElementById("days").textContent = days;
        document.getElementById("hours").textContent = hours;
        document.getElementById("minutes").textContent = minutes;
        document.getElementById("seconds").textContent = seconds;

    }, 1000);


    // =======================
    // SCROLL ANIMATION
    // =======================

    const sections = document.querySelectorAll(".section");

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add("show");

            }

        });

    }, {

        threshold: 0.2

    });

    sections.forEach(function (section) {

        section.classList.add("hidden");

        observer.observe(section);

    });

    // =======================
// ACTIVE NAVIGATION
// =======================

const navLinks = document.querySelectorAll(".bottom-nav a");

const allSections = document.querySelectorAll("main section");

window.addEventListener("scroll", function () {

    let current = "";

    allSections.forEach(section => {

        const sectionTop = section.offsetTop - 180;

        const sectionHeight = section.offsetHeight;

        if (pageYOffset >= sectionTop) {

            current = section.getAttribute("id");

        }

    });

    navLinks.forEach(link => {

        link.classList.remove("active");

        if (link.getAttribute("href") === "#" + current) {

            link.classList.add("active");

        }

    });

});

// =======================
// GALLERY LIGHTBOX
// =======================

const galleryImages = document.querySelectorAll(".gallery-item");

const lightbox = document.getElementById("lightbox");

const lightboxImage = document.getElementById("lightboxImage");

const closeLightbox = document.getElementById("closeLightbox");

const prevImage = document.getElementById("prevImage");

const nextImage = document.getElementById("nextImage");

let currentIndex = 0;

galleryImages.forEach((img, index)=>{

    img.addEventListener("click",()=>{

        currentIndex = index;

        lightboxImage.src = img.src;

        lightbox.classList.add("show");

    });

});

closeLightbox.addEventListener("click",()=>{

    lightbox.classList.remove("show");

});

prevImage.addEventListener("click",()=>{

    currentIndex--;

    if(currentIndex < 0){

        currentIndex = galleryImages.length - 1;

    }

    lightboxImage.src = galleryImages[currentIndex].src;

});

nextImage.addEventListener("click",()=>{

    currentIndex++;

    if(currentIndex >= galleryImages.length){

        currentIndex = 0;

    }

    lightboxImage.src = galleryImages[currentIndex].src;

});

lightbox.addEventListener("click",(e)=>{

    if(e.target===lightbox){

        lightbox.classList.remove("show");

    }

});

// =======================
// COPY REKENING
// =======================

const copyButtons = document.querySelectorAll(".copyBtn");

copyButtons.forEach(button => {

    button.addEventListener("click", function () {

        const rekening = this.dataset.copy;

        navigator.clipboard.writeText(rekening);

        this.innerHTML = "✔ Nomor berhasil disalin";

        setTimeout(() => {

            this.innerHTML = "Salin Nomor Rekening";

        }, 2000);

    });

});

});