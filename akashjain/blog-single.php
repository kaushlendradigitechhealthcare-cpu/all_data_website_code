<?php
require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';
$__cfg  = require __DIR__ . '/includes/site-config.php';
$__base = rtrim($__cfg['site_url'], '/');
$__e    = static function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

$blog = null; $__dbOk = true;
$__slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($__slug === '') { header('Location: blog.php', true, 302); exit; }
try {
    $__st = db()->prepare("SELECT title, slug, featured_image, short_description, content, author,
                                  seo_title, seo_description, seo_keywords, canonical_url, robots_meta,
                                  created_at, updated_at
                           FROM blogs WHERE slug = :s AND status = 'published' LIMIT 1");
    $__st->execute(['s' => $__slug]);
    $blog = $__st->fetch() ?: null;
} catch (Throwable $__ex) { $__dbOk = false; error_log('blog-single: ' . $__ex->getMessage()); }

$pageTitle = 'Kidney Health Blog | ' . $__cfg['brand'];
$pageDesc  = $__cfg['default_desc'];
$blogImg   = '';
if ($blog) {
    $pageTitle    = ($blog['seo_title'] ?: $blog['title']) . ' | ' . $__cfg['brand'];
    $pageDesc     = $blog['seo_description'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($blog['short_description'] ?: $blog['content']))), 0, 155);
    $pageKeywords = (string) $blog['seo_keywords'];
    $canonical    = $blog['canonical_url'] ?: $__base . '/blog-single.php?slug=' . rawurlencode($blog['slug']);
    $robots       = $blog['robots_meta'] ?: 'index,follow';
    $ogType       = 'article';
    if ($blog['featured_image']) {
        $blogImg   = 'uplode/' . upload_rel($blog['featured_image'], 'blogs');
        $pageImage = $__base . '/' . $blogImg;
    }
    $schemas = [[
        '@context' => 'https://schema.org', '@type' => 'BlogPosting',
        'headline' => mb_substr($blog['title'], 0, 110),
        'description' => $pageDesc,
        'author' => ['@type' => 'Person', 'name' => $blog['author'] ?: $__cfg['doctor']],
        'publisher' => ['@type' => 'Organization', 'name' => $__cfg['brand'], 'logo' => ['@type' => 'ImageObject', 'url' => $__base . '/images/logo.svg']],
        'datePublished' => date('c', strtotime($blog['created_at'])),
        'dateModified'  => date('c', strtotime($blog['updated_at'] ?: $blog['created_at'])),
        'mainEntityOfPage' => $canonical,
    ] + ($blogImg ? ['image' => $pageImage] : [])];
} elseif ($__dbOk) {
    http_response_code(404);
    $robots = 'noindex,follow';
    $pageTitle = 'Post Not Found | ' . $__cfg['brand'];
}
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque" id="blog-title"><?= $blog ? $__e($blog['title']) : 'Post not found' ?></h1>
                        <div class="post-single-meta wow fadeInUp">
							<ol class="breadcrumb">
                                <li><i class="fa-regular fa-user"></i> <span id="blog-author"><?= $blog ? $__e($blog['author'] ?: 'Admin') : '' ?></span></li>
								<li><i class="fa-regular fa-clock"></i> <span id="blog-date"><?= $blog ? $__e(date('j F Y', strtotime($blog['created_at']))) : '' ?></span></li>
                            </ol>
						</div>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Single Post Start -->
    <div class="page-single-post">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Post Featured Image Start -->
                    <?php if ($blogImg) : ?>
                    <div class="post-image">
                        <figure class="image-anime reveal">
                            <img src="<?= $__e($blogImg) ?>" alt="<?= $__e($blog['title']) ?>" id="blog-image" width="1200" height="675" fetchpriority="high">
                        </figure>
                    </div>
                    <?php endif; ?>
                    <!-- Post Featured Image Start -->

                    <!-- Post Single Content Start -->
                    <div class="post-content">
                        <!-- Post Entry Start -->
                        <div class="post-entry" id="blog-entry" data-static="true">
<?php if ($blog) { echo $blog['content']; } else { ?><p>Sorry, this blog post could not be found. <a href="blog.php">Read our latest posts</a>.</p><?php } ?>
                        </div>
                        <!-- Post Entry End -->

                        <!-- Post Tag Links Start -->
                        <div class="post-tag-links">
                            <div class="row align-items-center">
                                <div class="col-lg-8">
                                    <!-- Post Tags Start -->
                                    <div class="post-tags wow fadeInUp" data-wow-delay="0.5s">
                                        <span class="tag-links">
                                            Tags:
                                            <a href="#">Chronic Kidney Disease (CKD) Management</a>
                                            <a href="#">Exterior Treatment</a>
                                            <a href="#">Kidney Health</a>
                                        </span>
                                    </div>
                                    <!-- Post Tags End -->
                                </div>

                                <div class="col-lg-4">
                                    <!-- Post Social Links Start -->
                                    <div class="post-social-sharing wow fadeInUp" data-wow-delay="0.5s">
                                       <ul class="nf-social">
                   
                    <li><a href="https://www.instagram.com/drakashjain87/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                     <li><a href="https://www.facebook.com/profile.php?id=61594928120297" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="https://www.linkedin.com/in/dr-akash-jain-030aa0439/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
                    <li><a href="https://www.youtube.com/@Dr.AkashJain-87" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a></li>
               
                </ul>
                                    </div>
                                    <!-- Post Social Links End -->
                                </div>
                            </div>
                        </div>
                        <!-- Post Tag Links End -->
                    </div>
                    <!-- Post Single Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Single Post End -->
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>
