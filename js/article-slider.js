 document.addEventListener('DOMContentLoaded', function () {
            const slider = document.querySelector('.articles-container');
            const prevBtn = document.querySelector('.slider-nav.prev');
            const nextBtn = document.querySelector('.slider-nav.next');

            if (slider && prevBtn && nextBtn) {
                const cardWidth = 320 + 25;
                const scrollAmount = cardWidth * 2;

                function updateControls() {
                    const scrollLeft = slider.scrollLeft;
                    const maxScroll = slider.scrollWidth - slider.clientWidth;

                    prevBtn.disabled = scrollLeft <= 0;
                    nextBtn.disabled = scrollLeft >= maxScroll - 5;
                }

                prevBtn.addEventListener('click', () => {
                    slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                });

                nextBtn.addEventListener('click', () => {
                    slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                });

                slider.addEventListener('scroll', updateControls);

                updateControls();

                window.addEventListener('resize', function () {
                    setTimeout(updateControls, 100);
                });
            }
        });