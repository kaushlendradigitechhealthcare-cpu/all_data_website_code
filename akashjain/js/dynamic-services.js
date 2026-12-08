// Populates the services grid on services.php from the live database
// (via services-api.php). Falls back to an "empty" message if no
// services have been added yet in the admin panel.
document.addEventListener('DOMContentLoaded', function () {
    var row = document.getElementById('services-cards-row');
    if (!row) return;

    fetch('services-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success) { throw new Error('api'); }

            var services = data.services || [];

            if (services.length === 0) {
                row.innerHTML =
                    '<div class="col-12">' +
                    '<div style="text-align:center;padding:40px 20px;">' +
                    '<p style="font-size:16px;">No services have been added yet. ' +
                    'Add your first service from the <a href="admin/login.php">admin panel</a>.</p>' +
                    '</div></div>';
                return;
            }

            var html = '';
            services.forEach(function (s) {
                var desc = s.short_description || '';
                html +=
                    '<div class="col-xl-4 col-md-6">' +
                    '<div class="service-item wow fadeInUp' + (s.image ? ' has-bg' : '') + '"' + bgStyle(s.image) + '>' +
                    '<div class="service-item-header">' +
                    '<div class="service-item-tag"><ul><li><a href="service-single.php?slug=' + encodeURIComponent(s.slug) + '">' + escapeHtml(s.name) + '</a></li></ul></div>' +
                    '<div class="service-item-btn"><a href="service-single.php?slug=' + encodeURIComponent(s.slug) + '"><img src="images/arrow-primary.svg" alt=""></a></div>' +
                    '</div>' +
                    '<div class="service-item-body">' +
                    // '<div class="service-item-content"><h2><a href="service-single.php?slug=' + encodeURIComponent(s.slug) + '">' + escapeHtml(s.name) + '</a></h2><p>' + escapeHtml(desc) + '</p></div>' +
                    '</div></div></div>';
            });
            row.innerHTML = html;
        })
        .catch(function () {
            row.innerHTML = '<div class="col-12"><p style="text-align:center;padding:40px 20px;">Services are unavailable right now.</p></div>';
        });

    function bgStyle(src) {
        if (!src) return '';
        var url = encodeURI(src).replace(/'/g, '%27').replace(/"/g, '%22');
        return ' style="background-image:url(\'' + url + '\')"';
    }

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }
});
