// On service-single.php?slug=xxx, replaces the static placeholder
// content with the real service pulled from the database.
document.addEventListener('DOMContentLoaded', function () {
    var params = new URLSearchParams(window.location.search);
    var slug = params.get('slug');
    if (!slug) { window.location.replace('services.php'); return; }

    fetch('services-api.php?slug=' + encodeURIComponent(slug))
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success || !data.service) {
                var entry = document.getElementById('service-entry');
                if (entry) entry.innerHTML = '<p>Sorry, this service could not be found.</p>';
                return;
            }
            var s = data.service;
            var titleEl = document.getElementById('service-title');
            if (titleEl) titleEl.textContent = s.name;

            var crumbEl = document.getElementById('service-breadcrumb');
            if (crumbEl) crumbEl.textContent = s.name;

            document.title = (s.seo_title || s.name) + ' | NephroCare';

            var imgEl = document.getElementById('service-image');
            var figEl = imgEl ? imgEl.closest('.page-single-image') : null;
            if (imgEl) {
                if (s.image) {
                    imgEl.onerror = function () {
                        if (window.console) console.warn('Image failed to load:', imgEl.src);
                        if (figEl) figEl.style.display = 'none';
                    };
                    imgEl.src = s.image;
                } else if (figEl) {
                    figEl.style.display = 'none';   // no image uploaded -> no template placeholder
                }
            }

            var entryEl = document.getElementById('service-entry');
            if (entryEl) {
                if (s.full_description && s.full_description.trim() !== '') {
                    entryEl.innerHTML = s.full_description;
                } else if (s.short_description) {
                    entryEl.innerHTML = '<p>' + s.short_description + '</p>';
                }
            }
        })
        .catch(function () {});
});


// Left sidebar: live list of services (links to each service page + all services)
document.addEventListener('DOMContentLoaded', function () {
    var list = document.getElementById('service-sidebar-list');
    if (!list) return;
    var current = new URLSearchParams(window.location.search).get('slug');

    function esc(str) { var d = document.createElement('div'); d.textContent = str || ''; return d.innerHTML; }

    fetch('services-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            var services = (data && data.success && data.services) ? data.services : [];
            var html = '';
            services.forEach(function (s) {
                var cls = (s.slug === current) ? ' class="active"' : '';
                html += '<li><a href="service-single.php?slug=' + encodeURIComponent(s.slug) + '"' + cls + '>' + esc(s.name) + '</a></li>';
            });
            html += '<li><a href="services.php"><strong>View All Services</strong></a></li>';
            list.innerHTML = html;
        })
        .catch(function () {
            list.innerHTML = '<li><a href="services.php">View All Services</a></li>';
        });
});
