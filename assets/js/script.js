document.addEventListener("DOMContentLoaded", function () {

    // ==========================
    // COVER
    // ==========================

    const button = document.getElementById("openInvitation");
    const cover = document.getElementById("cover");
    const content = document.getElementById("mainContent");
    const music = document.getElementById("music");
    const musicButton = document.getElementById("musicButton");

    // Tombol buka undangan
    if (button) {

        button.addEventListener("click", function () {

            cover.style.display = "none";
            content.style.display = "block";
            document.querySelector('#bottomNav a[href="#hero"]').classList.add("active");
            document.body.style.overflow = "auto";

            music.play();

        });

    }

    // ==========================
    // COUNTDOWN
    // ==========================

    const weddingDate = new Date("November 19, 2026 08:00:00").getTime();

    function updateCountdown(id, value){

    const element = document.getElementById(id);

    if(element.innerHTML != value){

        element.style.transform = "scale(1.2)";

        element.innerHTML = value;

        setTimeout(function(){

            element.style.transform = "scale(1)";

        },200);

    }

}

    setInterval(function () {

        const now = new Date().getTime();
        const distance = weddingDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        updateCountdown("days", days);
        updateCountdown("hours", hours);
        updateCountdown("minutes", minutes);
        updateCountdown("seconds", seconds);

    }, 1000);


    // ==========================
    // RSVP AJAX
    // ==========================

    const form = document.getElementById("rsvpForm");

    if(form){

        form.addEventListener("submit", function(e){

            e.preventDefault();

            const formData = new FormData(form);

            fetch("proses/simpan_rsvp.php",{
                method:"POST",
                body:formData
            })
            .then(response => response.text())
            .then(data => {

                if(data.trim() === "success"){

                    const nama = form.nama.value;
                    const pesan = form.pesan.value;
                    const status = form.status.value;

                    const container = document.getElementById("wishContainer");

                    if(container){

                        const card = document.createElement("div");

                        card.className = "wish-card";

                        card.innerHTML = `
                            <h4>${nama}</h4>
                            <p>${pesan}</p>
                            <small>${status}</small>
                        `;

                        container.prepend(card);
                    }

                    form.reset();

                }

            });

        });

    }

    // ==========================
    // COPY REKENING
    // ==========================

    const copyButton = document.getElementById("copyButton");

    if(copyButton){

        copyButton.addEventListener("click", function(){

            const rekening = this.dataset.rekening;

            navigator.clipboard.writeText(rekening);

            this.innerHTML = "✓ Berhasil Disalin";

            setTimeout(()=>{

                this.innerHTML = "Salin Nomor Rekening";

            },2000);

        });

    }

   // ==========================
    // GALLERY
    // ==========================

    const galleryItems = document.querySelectorAll(".gallery-item");

    const lightbox = document.getElementById("lightbox");

    const lightboxImage = document.getElementById("lightboxImage");

    const closeLightbox = document.getElementById("closeLightbox");

    const prevImage = document.getElementById("prevImage");

    const nextImage = document.getElementById("nextImage");

    let currentIndex = 0;

    let startX = 0;

    let endX = 0;

    function showImage(index){

        lightboxImage.src = galleryItems[index].src;

    }

    // buka gambar
    galleryItems.forEach((item,index)=>{

        item.addEventListener("click",function(){

            currentIndex = index;

            showImage(currentIndex);

            lightbox.style.display = "flex";

        });

    });

    // tombol next
    nextImage.addEventListener("click",function(){

        currentIndex++;

        if(currentIndex >= galleryItems.length){

            currentIndex = 0;

        }

        showImage(currentIndex);

    });

    // tombol prev
    prevImage.addEventListener("click",function(){

        currentIndex--;

        if(currentIndex < 0){

            currentIndex = galleryItems.length-1;

        }

        showImage(currentIndex);

    });

    // tutup dengan tombol X
    closeLightbox.addEventListener("click",function(){

        lightbox.style.display="none";

    });

    // klik area hitam
    lightbox.addEventListener("click",function(e){

        if(e.target===lightbox){

            lightbox.style.display="none";

        }

    });

    // swipe mulai
    lightbox.addEventListener("touchstart",function(e){

        startX = e.touches[0].clientX;

    });

    // swipe selesai
    lightbox.addEventListener("touchend",function(e){

        endX = e.changedTouches[0].clientX;

        handleSwipe();

    });

    function handleSwipe(){

        const distance = startX-endX;

        if(distance>50){

            currentIndex++;

            if(currentIndex>=galleryItems.length){

                currentIndex=0;

            }

            showImage(currentIndex);

        }

        else if(distance<-50){

            currentIndex--;

            if(currentIndex<0){

                currentIndex=galleryItems.length-1;

            }

            showImage(currentIndex);

        }

    }

    // ==========================
    // SCROLL ANIMATION
    // ==========================

    const fadeSections = document.querySelectorAll(".fade-section");

    function revealSection(){

        fadeSections.forEach(section => {

            const top = section.getBoundingClientRect().top;

            const windowHeight = window.innerHeight;

            if(top < windowHeight - 100){

                section.classList.add("show");

            }

        });

    }

    window.addEventListener("scroll", revealSection);

    revealSection();

    // ==========================
    // ACTIVE MENU
    // ==========================

    const navLinks = document.querySelectorAll("#bottomNav a");

    const sections = document.querySelectorAll("main section");

    window.addEventListener("scroll", function(){

        let current = "";

        sections.forEach(section => {

            const sectionTop = section.offsetTop - 150;

            if(window.scrollY >= sectionTop){

                current = section.getAttribute("id");

            }

        });

        navLinks.forEach(link=>{

            link.classList.remove("active");

            if(link.getAttribute("href")==="#" + current){

                link.classList.add("active");

            }

        });

    });

    // ==========================
    // MUSIC BUTTON
    // ==========================

    let musicPlaying = true;

    musicButton.addEventListener("click", function(){

        if(musicPlaying){

            music.pause();

            musicButton.innerHTML = "🔇";

        }else{

            music.play();

            musicButton.innerHTML = "🎵";

        }

        musicPlaying = !musicPlaying;

    });

});

