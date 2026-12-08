<?php
require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';
$__cfg  = require __DIR__ . '/includes/site-config.php';
$__base = rtrim($__cfg['site_url'], '/');
$__e    = static function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

$svc = null; $svcList = []; $__dbOk = true;
$__slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($__slug === '') { header('Location: services.php', true, 302); exit; }
try {
    $__st = db()->prepare("SELECT name, slug, image, short_description, full_description,
                                  seo_title, seo_description, seo_keywords, canonical_url, updated_at
                           FROM services WHERE slug = :s AND status = 'active' LIMIT 1");
    $__st->execute(['s' => $__slug]);
    $svc = $__st->fetch() ?: null;
    $svcList = db()->query("SELECT name, slug FROM services WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
} catch (Throwable $__ex) { $__dbOk = false; error_log('service-single: ' . $__ex->getMessage()); }

$pageTitle = 'Kidney Treatment Services | ' . $__cfg['brand'];
$pageDesc  = $__cfg['default_desc'];
$svcImg    = '';
if ($svc) {
    $pageTitle    = ($svc['seo_title'] ?: $svc['name']) . ' | ' . $__cfg['brand'];
    $pageDesc     = $svc['seo_description'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($svc['short_description'] ?: $svc['full_description']))), 0, 155);
    $pageKeywords = (string) $svc['seo_keywords'];
    $canonical    = $svc['canonical_url'] ?: $__base . '/service-single.php?slug=' . rawurlencode($svc['slug']);
    if ($svc['image']) {
        $svcImg    = 'uplode/' . upload_rel($svc['image'], 'services');
        $pageImage = $__base . '/' . $svcImg;
    }
    $schemas = [[
        '@context' => 'https://schema.org', '@type' => 'MedicalWebPage',
        'name' => $svc['name'], 'description' => $pageDesc, 'url' => $canonical,
        'about' => ['@type' => 'MedicalProcedure', 'name' => $svc['name']],
        'publisher' => ['@type' => 'Organization', 'name' => $__cfg['brand']],
    ]];
} elseif ($__dbOk) {
    http_response_code(404);
    $robots = 'noindex,follow';
    $pageTitle = 'Service Not Found | ' . $__cfg['brand'];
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
                        <h1 class="text-anime-style-3" data-cursor="-opaque" id="service-title"><?= $svc ? $__e($svc['name']) : 'Service not found' ?></h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item"><a href="services.php">services</a></li>
                                <li class="breadcrumb-item active" aria-current="page" id="service-breadcrumb"><?= $svc ? $__e($svc['name']) : 'Not found' ?></li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Service Single Start -->
    <div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list wow fadeInUp">
                            <h2 class="page-category-list-title">Discover Our Services</h2>
                            <ul id="service-sidebar-list">
                                <?php foreach ($svcList as $__s) : ?>
                                <li><a href="service-single.php?slug=<?= rawurlencode($__s['slug']) ?>"<?= ($svc && $__s['slug'] === $svc['slug']) ? ' class="active"' : '' ?>><?= $__e($__s['name']) ?></a></li>
                                <?php endforeach; ?>
                                <li><a href="services.php"><strong>View All Services</strong></a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->
                        
                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
                            <!-- Sidebar CTA Icon Box Start -->
                            <!--<div class="icon-box">-->
                            <!--    <img src="images/icon-headphone-white.svg" alt="">-->
                            <!--</div>-->
                            <!-- Sidebar CTA Icon Box End -->

                            <!-- Sidebar CTA Content Start -->
                            <div class="sidebar-cta-content">
                                <h2>How Can We Help?</h2>
                                <p>Expert methods ensured a smooth, timely, and flawless interior</p>
                            </div>
                            <!-- Sidebar CTA Content End -->

                            <!-- Sidebar CTA List Start -->
                            <div class="sidebar-cta-list">
                                <ul>
                                    <li><i class="fa-solid fa-phone"></i><a href="tel:xxxxxxxx">+91 88001 10084, +91 88001 10086</a></li>
                                    <li><i class="fa-solid fa-envelope"></i><a href="mailto:consultkidneycare@gmail.com">consultkidneycare@gmail.com</a></li>
                                </ul>
                            </div>
                            <!-- Sidebar CTA List End -->
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-lg-8">
                    <!-- Service Single Content Start -->
                    <div class="service-single-content">
                        <!-- Page Single Image Start -->
                        <?php if ($svcImg) : ?>
                        <div class="page-single-image">
                            <figure class="image-anime reveal">
                                <img src="<?= $__e($svcImg) ?>" alt="<?= $__e($svc['name']) ?>" id="service-image" width="1200" height="675" fetchpriority="high">
                            </figure>
                        </div>
                        <?php endif; ?>
                        <!-- Page Single Image End -->
                        
                        <!-- Service Entry Start -->
                        <div class="service-entry" id="service-entry" data-static="true">
<?php if ($svc && trim((string) $svc['full_description']) !== '') { echo $svc['full_description']; } elseif ($svc) { echo '<p>' . $__e($svc['short_description']) . '</p>'; } else { ?><p>Sorry, this service could not be found. <a href="services.php">View all services</a>.</p><?php } ?>
                        </div>
                        <!-- Service Entry End -->

                      
                    </div>
                    <!-- Service Single Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Service Single End -->
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>
