// Populates the video grid on video-gallery.php from the live database
// (via videos-api.php). Falls back to an "empty" message if no videos
// have been added yet in the admin panel. js/function.js binds Magnific
// Popup to '.popup-video' directly (not delegated) at document-ready, so
// we re-run that binding here after injecting the new links.
document.addEventListener('DOMContentLoaded', function () {
    var row = document.getElementById('video-gallery-row');
    if (!row) return;

    fetch('videos-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success) { throw new Error('api'); }

            var videos = data.videos || [];

            if (videos.length === 0) {
                row.innerHTML =
                    '<div class="col-12">' +
                    '<div style="text-align:center;padding:40px 20px;">' +
                    '<p style="font-size:16px;">No videos have been added yet. ' +
                    'Add your first one from the <a href="admin/login.php">admin panel</a>.</p>' +
                    '</div></div>';
                return;
            }

            var html = '';
            videos.forEach(function (v, i) {
                var delay = i === 0 ? '' : ' data-wow-delay="' + Math.min(i * 0.2, 1.6) + 's"';
                var thumb = v.thumbnail || 'images/gallery-1.jpg';
                html +=
                    '<div class="col-lg-4 col-md-6">' +
                    '<div class="video-gallery-image wow fadeInUp"' + delay + '>' +
                    '<a href="' + v.youtube_url + '" class="popup-video" data-cursor-text="Play">' +
                    '<figure><img src="' + thumb + '" alt="' + escapeAttr(v.title) + '"></figure>' +
                    '</a></div></div>';
            });
            row.innerHTML = html;

            // Re-bind Magnific Popup for the freshly injected .popup-video
            // links (the static binding in function.js only covers elements
            // present at initial page load).
            if (window.jQuery && jQuery.fn.magnificPopup) {
                jQuery('.popup-video').magnificPopup({
                    type: 'iframe',
                    mainClass: 'mfp-fade',
                    removalDelay: 160,
                    preloader: false,
                    fixedContentPos: true
                });
            }
        })
        .catch(function () {
            row.innerHTML = '<div class="col-12"><p style="text-align:center;padding:40px 20px;">Videos are unavailable right now.</p></div>';
        });

    function escapeAttr(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }
});
