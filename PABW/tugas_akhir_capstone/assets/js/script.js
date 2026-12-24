
document.addEventListener("DOMContentLoaded", function () {

    // =========================
    // HERO SLIDESHOW
    // =========================

    const slides = document.querySelectorAll(".hero-slide");
    let currentSlide = 0;

    if (slides.length > 1) {

        setInterval(() => {

            slides[currentSlide].classList.remove("active");

            currentSlide = (currentSlide + 1) % slides.length;

            slides[currentSlide].classList.add("active");

        }, 5000);

    }


    // =========================
    // SLIDER FUNCTION
    // =========================

    function setupSlider(config) {

        const slider = document.querySelector(config.slider);
        const wrapper = document.querySelector(config.wrapper);
        const cards = document.querySelectorAll(config.card);
        const next = document.getElementById(config.next);
        const prev = document.getElementById(config.prev);

        if (!slider || !wrapper || cards.length === 0) return;

        let index = 0;
        let autoPlay;

        function updateSlider() {

            const cardWidth = cards[0].getBoundingClientRect().width;

            const style = window.getComputedStyle(slider);
            const gap = parseFloat(style.columnGap) ||
                        parseFloat(style.gap) || 0;

            const maxTranslate = Math.max(
                0,
                slider.scrollWidth - wrapper.clientWidth
            );

            const translate = Math.min(
                index * (cardWidth + gap),
                maxTranslate
            );

            slider.style.transform =
                `translate3d(-${translate}px, 0, 0)`;

            if (prev) {
                prev.disabled = index === 0;
            }

            if (next) {
                next.disabled = translate >= maxTranslate - 1;
            }

        }

        function moveNext() {

            const maxTranslate = Math.max(
                0,
                slider.scrollWidth - wrapper.clientWidth
            );

            const cardWidth = cards[0].getBoundingClientRect().width;
            const style = window.getComputedStyle(slider);
            const gap = parseFloat(style.columnGap) ||
                        parseFloat(style.gap) || 0;

            const maxIndex = Math.ceil(
                maxTranslate / (cardWidth + gap)
            );

            index = Math.min(index + 1, maxIndex);

            updateSlider();

        }

        function movePrev() {

            index = Math.max(0, index - 1);

            updateSlider();

        }

        if (next) {
            next.addEventListener("click", () => {
                moveNext();
                resetAutoPlay();
            });
        }

        if (prev) {
            prev.addEventListener("click", () => {
                movePrev();
                resetAutoPlay();
            });
        }

        function startAutoPlay() {

            stopAutoPlay();

            autoPlay = setInterval(() => {

                const maxTranslate = Math.max(
                    0,
                    slider.scrollWidth - wrapper.clientWidth
                );

                const currentTranslate = Math.abs(
                    new DOMMatrixReadOnly(
                        getComputedStyle(slider).transform
                    ).m41
                );

                if (currentTranslate >= maxTranslate - 1) {
                    index = 0;
                    updateSlider();
                } else {
                    moveNext();
                }

            }, 4500);

        }

        function stopAutoPlay() {
            clearInterval(autoPlay);
        }

        function resetAutoPlay() {
            startAutoPlay();
        }

        wrapper.addEventListener("mouseenter", stopAutoPlay);
        wrapper.addEventListener("mouseleave", startAutoPlay);

        wrapper.addEventListener("touchstart", stopAutoPlay);
        wrapper.addEventListener("touchend", startAutoPlay);

        window.addEventListener("resize", updateSlider);

        updateSlider();
        startAutoPlay();

    }


    // DESTINATION SLIDER
    setupSlider({
        slider: ".destination-slider",
        wrapper: ".destination-slider-wrapper",
        card: ".destination-card",
        next: "destination-next",
        prev: "destination-prev"
    });


    // VIDEO SLIDER
    setupSlider({
        slider: ".video-slider",
        wrapper: ".video-slider-wrapper",
        card: ".video-card",
        next: "video-next",
        prev: "video-prev"
    });


    // =========================
    // SCROLL REVEAL
    // =========================

    const revealItems = document.querySelectorAll(".reveal-item");

    if ("IntersectionObserver" in window) {

        const revealObserver = new IntersectionObserver(
            (entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("is-visible");

                        revealObserver.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.12
            }
        );

        revealItems.forEach((item) => {
            revealObserver.observe(item);
        });

    } else {

        revealItems.forEach((item) => {
            item.classList.add("is-visible");
        });

    }

});
