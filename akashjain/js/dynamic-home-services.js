// Home page "Our Services" slider - filled entirely from the database
// (services-api.php). Cards show only the service image + heading.
// Runs AFTER js/function.js, so we destroy the empty Swiper it created and
// re-create it once the real slides exist (required for loop mode).
document.addEventListener('DOMContentLoaded', function () {
    var container = document.querySelector('.service-slider .swiper');
    if (!container) return;
    var wrapper = container.querySelector('.swiper-wrapper');
    if (!wrapper) return;

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    function escapeAttr(str) {
        return escapeHtml(str).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function showMessage(msg) {
        wrapper.innerHTML = '<div class="swiper-slide"><p class="service-empty">' + msg + '</p></div>';
    }

    fetch('services-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            var services = (data && data.success && data.services) ? data.services.slice(0, 8) : [];
            if (services.length === 0) {
                showMessage('No services have been added yet.');
                return;
            }

            // laptop/desktop: expanding photo strips (max 5), no slider. Mobile keeps the swipe slider.
            var asStrips = window.matchMedia && window.matchMedia('(min-width: 992px)').matches;
            if (asStrips) { services = services.slice(0, 5); }
            var html = '';
            services.forEach(function (s) {
                var link = 'service-single.php?slug=' + encodeURIComponent(s.slug);
                var name = s.name || '';
                var imgHtml = s.image
                    ? '<img src="' + escapeAttr(encodeURI(s.image)) + '" alt="' + escapeAttr(name) + '">'
                    : '';

                html +=
                    '<div class="swiper-slide">' +
                        '<a href="' + escapeAttr(link) + '" class="service-card">' +
                            '<figure class="service-card-img' + (s.image ? '' : ' no-img') + '">' + imgHtml + '</figure>' +
                            '<div class="service-card-title">' +
                                '<h3>' + escapeHtml(name) + '</h3>' +
                                '<span class="service-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>' +
                            '</div>' +
                        '</a>' +
                    '</div>';
            });
            wrapper.innerHTML = html;

            if (container.swiper) { container.swiper.destroy(true, true); }
            if (asStrips) { container.classList.add('is-strips'); return; }
            new Swiper('.service-slider .swiper', {
                slidesPerView: 1,
                speed: 1200,
                spaceBetween: 30,
                loop: services.length > 3,
                autoplay: { delay: 5000, disableOnInteraction: false },
                observer: true,
                observeParents: true,
                pagination: { el: '.service-pagination', clickable: true },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1300: { slidesPerView: 3 }
                }
            });
        })
        .catch(function () {
            showMessage('Services are unavailable right now.');
        });
});