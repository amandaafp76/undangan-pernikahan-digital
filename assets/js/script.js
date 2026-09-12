document.addEventListener("DOMContentLoaded", function () {

    // ==========================
    // COVER
    // ==========================

    const button = document.getElementById("openInvitation");
    const cover = document.getElementById("cover");
    const content = document.getElementById("mainContent");

    const openingVideo = document.getElementById("openingVideo");
    const weddingVideo = document.getElementById("weddingVideo");
    const skipVideo = document.getElementById("skipVideo");

    const music = document.getElementById("music");
    const musicButton = document.getElementById("musicButton");

    // Tombol buka undangan
    if (button) {

        button.addEventListener("click", function () {

        cover.style.display = "none";

        content.style.display = "block";

        document.body.style.overflow = "auto";

        music.play();

        weddingVideo.play().catch(function(error){

            console.log("Video gagal diputar:", error);

        });

    });

    // ==========================
    // SELESAI OPENING VIDEO
    // ==========================

    function showInvitation(){

        openingVideo.style.display = "none";

        content.style.display = "block";

        document.querySelector('#bottomNav a[href="#hero"]').classList.add("active");

    }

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
                    const pesan = form.pesan.value || '';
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

    const hero = document.getElementById("hero");

    window.addEventListener("scroll", function(){

        if(window.scrollY > 100){

            hero.classList.add("show");

        }

    });

});

// ==========================
// COPY REKENING - FIXED VERSION
// ==========================

document.addEventListener('DOMContentLoaded', function() {
    
    // Ambil semua tombol dengan class btn-copy
    const copyButtons = document.querySelectorAll('.btn-copy');
    
    copyButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Ambil nomor rekening dari attribute data-rekening
            const rekening = this.getAttribute('data-rekening');
            
            // Coba copy dengan Clipboard API
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(rekening)
                    .then(function() {
                        // Ubah teks tombol menjadi "Berhasil Disalin!"
                        const originalText = button.textContent;
                        button.textContent = '✓ Berhasil Disalin!';
                        button.style.background = '#28a745';
                        button.style.color = '#fff';
                        
                        // Kembalikan ke teks semula setelah 2 detik
                        setTimeout(function() {
                            button.textContent = originalText;
                            button.style.background = '';
                            button.style.color = '';
                        }, 2000);
                    })
                    .catch(function(err) {
                        console.error('Gagal menyalin: ', err);
                        // Fallback: gunakan metode lama
                        fallbackCopy(rekening, button);
                    });
            } else {
                // Fallback untuk browser yang tidak support Clipboard API
                fallbackCopy(rekening, button);
            }
        });
    });
    
    // Fungsi fallback untuk copy (metode lama)
    function fallbackCopy(text, button) {
        // Buat input temporary
        const tempInput = document.createElement('input');
        tempInput.value = text;
        document.body.appendChild(tempInput);
        tempInput.select();
        tempInput.setSelectionRange(0, 99999);
        
        try {
            document.execCommand('copy');
            const originalText = button.textContent;
            button.textContent = '✓ Berhasil Disalin!';
            button.style.background = '#28a745';
            button.style.color = '#fff';
            
            setTimeout(function() {
                button.textContent = originalText;
                button.style.background = '';
                button.style.color = '';
            }, 2000);
        } catch (err) {
            console.error('Gagal menyalin: ', err);
            alert('Gagal menyalin nomor rekening. Silakan salin manual: ' + text);
        }
        
        document.body.removeChild(tempInput);
    }
    
    // ==========================
    // JUGA TAMBAHKAN: Copy dengan klik pada nomor rekening
    // ==========================
    
    const rekeningElements = document.querySelectorAll('.nomor-rekening');
    rekeningElements.forEach(function(el) {
        el.style.cursor = 'pointer';
        el.title = 'Klik untuk salin nomor rekening';
        
        el.addEventListener('click', function() {
            const rekening = this.textContent.trim();
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(rekening)
                    .then(function() {
                        // Tampilkan notifikasi
                        const originalText = this.textContent;
                        this.textContent = '✓ Tersalin!';
                        this.style.color = '#28a745';
                        
                        setTimeout(() => {
                            this.textContent = originalText;
                            this.style.color = '';
                        }, 2000);
                    }.bind(this))
                    .catch(function(err) {
                        console.error('Gagal menyalin: ', err);
                        fallbackCopy(rekening, this);
                    }.bind(this));
            } else {
                fallbackCopy(rekening, this);
            }
        });
    });
    
});

