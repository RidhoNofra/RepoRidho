<?php
require_once __DIR__ . '/functions.php';
require_login();
require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    db()->prepare('UPDATE products SET is_deleted = 1, updated_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$id]);
    flash('success', 'Produk dihapus (soft delete). Anda bisa undo.');
}
header('Location: products.php');
exit;
