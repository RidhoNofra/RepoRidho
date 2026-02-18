<?php
require_once __DIR__ . '/functions.php';
require_login();
require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    db()->prepare('UPDATE products SET is_deleted = 0, updated_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$id]);
    flash('success', 'Produk berhasil dipulihkan.');
}
header('Location: products.php');
exit;
