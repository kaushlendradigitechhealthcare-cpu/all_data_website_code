// Populates the photo grid on image-gallery.php from the live database
// (via gallery-api.php). Falls back to an "empty" message if no images
// have been added yet in the admin panel. Re-triggers the Magnific Popup
// zoom-gallery binding (delegated in js/function.js) so newly injected
// thumbnails open in the lightbox too.
document.addEventListener('DOMContentLoaded', function () {
    var row = document.getElementById('gallery-items-row');
    if (!row) return;

    fetch('gallery-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success) { throw new Error('api'); }

            var images = data.images || [];

            if (images.length === 0) {
                row.innerHTML =
                    '<div class="col-12">' +
                    '<div style="text-align:center;padding:40px 20px;">' +
                    '<p style="font-size:16px;">No gallery images have been added yet. ' +
                    'Add your first one from the <a href="admin/login.php">admin panel</a>.</p>' +
                    '</div></div>';
                return;
            }

            var html = '';
            images.forEach(function (g, i) {
                var delay = i === 0 ? '' : ' data-wow-delay="' + Math.min(i * 0.2, 1.6) + 's"';
                var alt = g.alt_text || g.title || '';
                html +=
                    '<div class="col-lg-4 col-6">' +
                    '<div class="photo-gallery wow fadeInUp"' + delay + '>' +
                    '<a href="' + escapeAttr(g.image) + '" data-cursor-text="View">' +
                    '<figure class="image-anime"><img src="' + escapeAttr(g.image) + '" alt="' + escapeAttr(alt) + '"></figure>' +
                    '</a></div></div>';
            });
            row.innerHTML = html;

            // js/function.js binds Magnific Popup to '.gallery-items' with a
            // delegated selector ('a'), so it already picks up these new
            // anchors automatically - no re-init needed.
        })
        .catch(function () {
            row.innerHTML = '<div class="col-12"><p style="text-align:center;padding:40px 20px;">The gallery is unavailable right now.</p></div>';
        });

    function escapeAttr(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }
});
