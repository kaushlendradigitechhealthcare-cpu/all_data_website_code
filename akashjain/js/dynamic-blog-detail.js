// On blog-single.php?slug=xxx, replaces the static placeholder
// content with the real blog post pulled from the database.
document.addEventListener('DOMContentLoaded', function () {
    var params = new URLSearchParams(window.location.search);
    var slug = params.get('slug');
    if (!slug) return; // no slug in URL -> leave the static preview post as-is

    fetch('blogs-api.php?slug=' + encodeURIComponent(slug))
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success || !data.blog) {
                var entry = document.getElementById('blog-entry');
                if (entry) entry.innerHTML = '<p>Sorry, this blog post could not be found.</p>';
                return;
            }
            var b = data.blog;
            var titleEl = document.getElementById('blog-title');
            if (titleEl) titleEl.textContent = b.title;

            document.title = (b.seo_title || b.title) + ' | NephroCare';

            var authorEl = document.getElementById('blog-author');
            if (authorEl) authorEl.textContent = b.author;

            var dateEl = document.getElementById('blog-date');
            if (dateEl && b.date) {
                var d = new Date(b.date.replace(' ', 'T'));
                if (!isNaN(d)) {
                    dateEl.textContent = d.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });
                }
            }

            var imgEl = document.getElementById('blog-image');
            var figEl = imgEl ? imgEl.closest('.post-image') : null;
            if (imgEl) {
                if (b.image) {
                    imgEl.onerror = function () {
                        if (window.console) console.warn('Image failed to load:', imgEl.src);
                        if (figEl) figEl.style.display = 'none';
                    };
                    imgEl.src = b.image;
                } else if (figEl) {
                    figEl.style.display = 'none';   // no image uploaded -> no template placeholder
                }
            }

            var entryEl = document.getElementById('blog-entry');
            if (entryEl && b.content) entryEl.innerHTML = b.content;
        })
        .catch(function () {});
});
