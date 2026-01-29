$(document).ready(function() {
    // Update year in footer
    $('#currentYear').text(new Date().getFullYear());

    // Navbar scroll effect
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('scrolled');
        } else {
            $('.navbar').removeClass('scrolled');
        }
    });

    // Animate on scroll functionality
    const $animateElements = $('.animate-on-scroll');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                $(entry.target).addClass('visible');

                // Animate stat numbers
                const $statNumber = $(entry.target).find('.stat-number');
                if ($statNumber.length && !$statNumber.data('animated')) {
                    const finalValue = parseInt($statNumber.data('count'));
                    animateValue($statNumber, 0, finalValue, 1500);
                    $statNumber.data('animated', true);
                }
            }
        });
    }, { threshold: 0.1 });

    $animateElements.each(function() {
        observer.observe(this);
    });

    // Animate number counting function
    function animateValue($element, start, end, duration) {
        let startTimestamp = null;

        function step(timestamp) {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            $element.text(value.toLocaleString());
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

    // Property card hover effects enhancement
    $('.property-card').hover(
        function() { $(this).css('z-index', 10); },
        function() { $(this).css('z-index', 1); }
    );

    // Initialize Bootstrap tooltips
    $('[data-bs-toggle="tooltip"]').each(function() {
        new bootstrap.Tooltip(this);
    });
});