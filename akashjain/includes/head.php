<?php
// Shared <head>. A page may set these BEFORE including this file:
//   $pageTitle, $pageDesc, $pageKeywords, $pageImage, $canonical, $robots, $ogType,
//   $schemas (array of JSON-LD arrays), $extraHead (raw HTML)
$cfg = require __DIR__ . '/site-config.php';
$h   = static function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

$pageTitle    = (!empty($pageTitle)) ? $pageTitle : $cfg['default_title'];
$pageDesc     = (!empty($pageDesc))  ? $pageDesc  : $cfg['default_desc'];
$pageKeywords = $pageKeywords ?? '';
$robots       = $robots ?? 'index,follow';
$ogType       = $ogType ?? 'website';
$baseUrl      = rtrim($cfg['site_url'], '/');
$pageImage    = $pageImage ?? ($baseUrl . '/images/hero-bg-image.jpg');
if (empty($canonical)) {
    $path      = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $path      = preg_replace('#/index\.php$#', '/', $path);
    $canonical = $baseUrl . $path;
}
$schemas = $schemas ?? [];
?>
<!DOCTYPE html>
<html lang="en-IN">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- SEO -->
	<title><?= $h($pageTitle) ?></title>
	<meta name="description" content="<?= $h($pageDesc) ?>">
<?php if ($pageKeywords !== '') : ?>
	<meta name="keywords" content="<?= $h($pageKeywords) ?>">
<?php endif; ?>
	<meta name="author" content="<?= $h($cfg['doctor']) ?>">
	<meta name="robots" content="<?= $h($robots) ?>">
	<link rel="canonical" href="<?= $h($canonical) ?>">

	<!-- Open Graph / Twitter -->
	<meta property="og:type" content="<?= $h($ogType) ?>">
	<meta property="og:site_name" content="<?= $h($cfg['brand']) ?>">
	<meta property="og:locale" content="en_IN">
	<meta property="og:title" content="<?= $h($pageTitle) ?>">
	<meta property="og:description" content="<?= $h($pageDesc) ?>">
	<meta property="og:url" content="<?= $h($canonical) ?>">
	<meta property="og:image" content="<?= $h($pageImage) ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?= $h($pageTitle) ?>">
	<meta name="twitter:description" content="<?= $h($pageDesc) ?>">
	<meta name="twitter:image" content="<?= $h($pageImage) ?>">

<?php foreach ($schemas as $schema) : ?>
	<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>

	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.svg">
	<!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&amp;family=Figtree:wght@300..900&amp;display=swap" rel="stylesheet">
	<!-- Bootstrap Css -->
	<link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="css/slicknav.min.css" rel="stylesheet">
	<!-- Swiper Css -->
	<link rel="stylesheet" href="css/swiper-bundle.min.css">
	<!-- Animated Css -->
	<link href="css/animate.css" rel="stylesheet">
	<!-- Magnific Popup Core Css File -->
	<link rel="stylesheet" href="css/magnific-popup.css">
	<!-- Image Comparision Css File -->
	<link rel="stylesheet" href="css/twentytwenty.css">
	<!-- Mouse Cursor Css File -->
	<link rel="stylesheet" href="css/mousecursor.css">
	<!-- Main Custom Css -->
	<link href="css/custom.css?v=20261104" rel="stylesheet" media="screen">
	<!-- Floating chat widget -->
	<link rel="stylesheet" href="css/chatbot.css?v=1">
	<!-- Every section fits the laptop screen -->
	<link rel="stylesheet" href="css/fit-screen.css?v=13">
    <link rel="stylesheet" href="css/fit-screen-v4.css?v=9">
    <link rel="stylesheet" href="css/fit-screen-v5.css?v=9">
	<!-- Font Awesome 6.7.2 (single CDN copy; custom.css now uses the same 'Font Awesome 6 Free' family) -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/v4-shims.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
	<?php if (!empty($extraHead)) { echo $extraHead; } ?>
</head>
