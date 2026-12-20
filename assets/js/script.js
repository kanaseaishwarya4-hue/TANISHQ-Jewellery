
/* =================================
   TANISHQ IMAGE CAROUSEL
================================= */

const track = document.getElementById("carouselTrack");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");
const dotsContainer = document.getElementById("carouselDots");

if (track && prevBtn && nextBtn && dotsContainer) {

    const slides = document.querySelectorAll(".carousel-slide");

    let currentIndex = 0;
    let autoPlay;

    // CREATE DOTS
    slides.forEach((slide, index) => {

        const dot = document.createElement("button");

        dot.addEventListener("click", () => {
            currentIndex = index;
            updateCarousel();
            restartAutoPlay();
        });

        dotsContainer.appendChild(dot);

    });

    const dots = dotsContainer.querySelectorAll("button");

    // UPDATE CAROUSEL
    function updateCarousel() {

        track.style.transform =
            `translateX(-${currentIndex * 100}%)`;

        dots.forEach((dot, index) => {

            dot.classList.toggle(
                "active",
                index === currentIndex
            );

        });

    }

    // NEXT
    function nextSlide() {

        currentIndex++;

        if (currentIndex >= slides.length) {
            currentIndex = 0;
        }

        updateCarousel();

    }

    // PREVIOUS
    function previousSlide() {

        currentIndex--;

        if (currentIndex < 0) {
            currentIndex = slides.length - 1;
        }

        updateCarousel();

    }

    nextBtn.addEventListener("click", () => {
        nextSlide();
        restartAutoPlay();
    });

    prevBtn.addEventListener("click", () => {
        previousSlide();
        restartAutoPlay();
    });

    // AUTOMATIC SLIDESHOW
    function startAutoPlay() {

        autoPlay = setInterval(nextSlide, 4000);

    }

    function restartAutoPlay() {

        clearInterval(autoPlay);
        startAutoPlay();

    }

    updateCarousel();
    startAutoPlay();

}
