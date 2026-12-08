// Populates the homepage "Latest Blogs" teaser grid from the live
// database (via blogs-api.php). Mirrors js/dynamic-blogs.js but caps
// the count at 3 to match the homepage's 3-column layout.
document.addEventListener('DOMContentLoaded', function () {
    var row = document.getElementById('home-blog-row');
    if (!row) return;

    fetch('blogs-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            var blogs = (data && data.success && data.blogs) ? data.blogs.slice(0, 3) : [];
            if (blogs.length === 0) {
                row.innerHTML = '<div class="col-12"><p style="text-align:center;padding:40px 20px;">No blog posts have been published yet.</p></div>';
                return;
            }

            var html = '';
            blogs.forEach(function (b, i) {
                var img = b.image || 'images/post-1.jpg';
                var delay = i === 0 ? '' : ' data-wow-delay="' + (i * 0.2) + 's"';
                html +=
                    '<div class="col-xl-4 col-md-6">' +
                    '<div class="post-item wow fadeInUp"' + delay + '>' +
                    '<div class="post-featured-image"><a href="' + b.link + '" data-cursor-text="View"><figure><img src="' + escapeHtml(img) + '" alt="' + escapeHtml(b.title) + '"></figure></a></div>' +
                    '<div class="post-item-body">' +
                    '<div class="post-item-content"><h2><a href="' + b.link + '">' + escapeHtml(b.title) + '</a></h2></div>' +
                    '<div class="post-item-btn"><a href="' + b.link + '" class="readmore-btn">Read More</a></div>' +
                    '</div></div></div>';
            });
            row.innerHTML = html;
        })
        .catch(function () {
            row.innerHTML = '<div class="col-12"><p style="text-align:center;padding:40px 20px;">Blog posts are unavailable right now.</p></div>';
        });

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }
});
