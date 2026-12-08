<?php
$currentFile = basename($_SERVER['SCRIPT_NAME']);
$tabs = [
    'general.php'  => 'General',
    'seo.php'      => 'SEO',
    'email.php'    => 'Email Configuration',
    'contact.php'  => 'Contact Settings',
    'consultation.php' => 'Online Consultation',
    'security.php' => 'Security',
];
?>
<ul class="nav nav-tabs settings-tabs mb-3">
  <?php foreach ($tabs as $file => $label): ?>
    <li class="nav-item">
      <a class="nav-link <?= $currentFile === $file ? 'active' : '' ?>" href="<?= e($file) ?>"><?= e($label) ?></a>
    </li>
  <?php endforeach; ?>
</ul>
