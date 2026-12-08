<?php
/**
 * generate-hash.php
 * TEMPORARY helper — delete this file after use, do not leave it on a live server.
 * Open it in a browser, type a password, and it shows the exact hash to paste
 * into the `password` column of the `admins` table via phpMyAdmin.
 */
$hash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['password'])) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
}
?><!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Password Hash Generator</title></head>
<body style="font-family:sans-serif; max-width:600px; margin:40px auto;">
<h3>Password Hash Generator (delete this file when done!)</h3>
<form method="POST">
  <input type="text" name="password" placeholder="Type a plain-text password" style="width:300px; padding:6px;" required>
  <button type="submit">Generate Hash</button>
</form>
<?php if ($hash): ?>
  <p><strong>Copy this whole value into the <code>password</code> column for your admin row:</strong></p>
  <textarea style="width:100%; height:60px;" readonly onclick="this.select()"><?= htmlspecialchars($hash) ?></textarea>
  <p>It should start with <code>$2y$</code>. In phpMyAdmin, edit the row, paste this into the <code>password</code> field, and save.</p>
<?php endif; ?>
</body></html>
