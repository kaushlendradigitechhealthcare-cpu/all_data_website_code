/**
 * services-menu.js
 * Fills the "Services" nav dropdown with the live list of services coming
 * from the admin panel (via services-api.php). Runs as a synchronous
 * request on purpose, so the menu is already built before SlickNav
 * (js/function.js) clones the menu for the mobile "responsive-menu".
 */
(function () {
    function buildServicesMenu(services) {
        var menu = document.getElementById('services-submenu');
        if (!menu) return;

        menu.innerHTML = '';

        if (!services || !services.length) {
            menu.innerHTML = '<li class="nav-item"><a class="nav-link" href="services.php">View All Services</a></li>';
            return;
        }

        services.forEach(function (s) {
            var li = document.createElement('li');
            li.className = 'nav-item';

            var a = document.createElement('a');
            a.className = 'nav-link';
            a.href = s.link;
            a.textContent = s.name;

            li.appendChild(a);
            menu.appendChild(li);
        });

        var viewAll = document.createElement('li');
        viewAll.className = 'nav-item';
        viewAll.innerHTML = '<a class="nav-link" href="services.php"><strong>View All Services</strong></a>';
        menu.appendChild(viewAll);
    }

    function buildFooterServices(services) {
        var heads = document.querySelectorAll('.footer-links h2');
        heads.forEach(function (h) {
            if (h.textContent.trim() !== 'Our Services') return;
            var ul = h.parentNode.querySelector('ul');
            if (!ul) return;
            var html = '';
            (services || []).forEach(function (s) {
                var a = document.createElement('a');
                a.textContent = s.name;
                html += '<li><a href="' + s.link + '">' + a.innerHTML + '</a></li>';
            });
            html += '<li><a href="services.php">View All Services</a></li>';
            ul.innerHTML = html;
        });
    }

    try {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'services-api.php', false);
        xhr.send(null);

        if (xhr.status === 200) {
            var data = JSON.parse(xhr.responseText);
            if (data.success) {
                buildServicesMenu(data.services);
                buildFooterServices(data.services);
            }
        }
    } catch (e) {
        // If the API can't be reached, the static "Services" link in the
        // markup still works - the dropdown will just be empty/hidden.
    }
})();
