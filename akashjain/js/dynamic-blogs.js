// Populates the blog grid on blog.php from the live database
// (via blogs-api.php). Falls back to an "empty" message if no
// blogs have been published yet in the admin panel.
document.addEventListener('DOMContentLoaded', function () {
    var row = document.getElementById('blog-cards-row');
    if (!row) return;

    fetch('blogs-api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.success) { throw new Error('api'); }

            var blogs = data.blogs || [];

            if (blogs.length === 0) {
                row.innerHTML =
                    '<div class="col-12">' +
                    '<div style="text-align:center;padding:40px 20px;">' +
                    '<p style="font-size:16px;">No blog posts have been published yet. ' +
                    'Add your first post from the <a href="admin/login.php">admin panel</a>.</p>' +
                    '</div></div>';
                return;
            }

            var html = '';
            blogs.forEach(function (b) {
                var img = b.image || 'images/post-1.jpg';
                html +=
                    '<div class="col-xl-4 col-md-6">' +
                    '<div class="post-item wow fadeInUp">' +
                    '<div class="post-featured-image"><a href="' + b.link + '" data-cursor-text="View"><figure><img src="' + escapeHtml(img) + '" alt=""></figure></a></div>' +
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
