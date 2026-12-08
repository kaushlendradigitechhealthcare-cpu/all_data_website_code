<?php
/**
 * header.php
 * Shared top-of-page layout for every logged-in admin screen.
 * Expects $pageTitle to be set by the including page. Requires auth.php (require_login already called).
 */
$admin = current_admin();
$siteName = get_setting('general', 'website_name', 'Admin Panel');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<title><?= e($pageTitle ?? 'Dashboard') ?> - <?= e($siteName) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="<?= e(ADMIN_URL) ?>/assets/css/style.css">
</head>
<body>
<div class="d-flex">
  <nav class="admin-sidebar bg-dark text-white p-3" style="width:230px; min-height:100vh;">
    <h5 class="mb-4"><?= e($siteName) ?></h5>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/dashboard/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/blogs/index.php"><i class="fa-solid fa-newspaper"></i> Blogs</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/videos/index.php"><i class="fa-solid fa-video"></i> Videos</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/services/index.php"><i class="fa-solid fa-list-check"></i> Services</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/testimonials/index.php"><i class="fa-solid fa-star"></i> Testimonials</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/gallery/index.php"><i class="fa-solid fa-images"></i> Gallery</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/contacts/index.php"><i class="fa-solid fa-envelope"></i> Contacts</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/consultations/index.php"><i class="fa-solid fa-video"></i> Consultations</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/settings/general.php"><i class="fa-solid fa-gear"></i> Settings</a></li>
      <li class="nav-item mt-4"><a class="nav-link text-white" href="<?= e(ADMIN_URL) ?>/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
  </nav>
  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0"><?= e($pageTitle ?? '') ?></h4>
      <span class="text-muted"><?= e($admin['username'] ?? $admin['email'] ?? '') ?></span>
    </div>
    <?php foreach (get_flash_messages() as $flash): ?>
      <div class="alert alert-<?= e($flash['type'] === 'success' ? 'success' : 'danger') ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>