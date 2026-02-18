<?php
require_once __DIR__ . '/functions.php';
require_login();

$qty = $_POST['qty'] ?? [];
if (!is_array($qty)) {
    flash('error', 'Input tidak valid.');
    header('Location: beli.php');
    exit;
}

$selected = [];
foreach ($qty as $productId => $amount) {
    $productId = (int)$productId;
    $amount = (int)$amount;
    if ($productId > 0 && $amount > 0) {
        $selected[$productId] = $amount;
    }
}

if (!$selected) {
    flash('error', 'Pilih minimal 1 produk.');
    header('Location: beli.php');
    exit;
}

$pdo = db();
$user = current_user();

try {
    $pdo->beginTransaction();
    $total = 0.0;
    $items = [];

    $stmtProd = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = ? AND is_deleted = 0');
    foreach ($selected as $productId => $amount) {
        $stmtProd->execute([$productId]);
        $p = $stmtProd->fetch();
        if (!$p) {
            throw new RuntimeException('Produk tidak ditemukan.');
        }
        if ($amount > (int)$p['stock']) {
            throw new RuntimeException('Stok tidak cukup untuk ' . $p['name']);
        }
        $line = $amount * (float)$p['price'];
        $total += $line;
        $items[] = ['id' => $productId, 'qty' => $amount, 'price' => (float)$p['price'], 'line' => $line];
    }

    $pdo->prepare('INSERT INTO orders (user_id, total) VALUES (?,?)')->execute([$user['id'], $total]);
    $orderId = (int)$pdo->lastInsertId();

    $insItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price, line_total) VALUES (?,?,?,?,?)');
    $updStock = $pdo->prepare('UPDATE products SET stock = stock - ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');

    foreach ($items as $item) {
        $insItem->execute([$orderId, $item['id'], $item['qty'], $item['price'], $item['line']]);
        $updStock->execute([$item['qty'], $item['id']]);
    }

    $pdo->commit();
    flash('success', 'Checkout berhasil. Total belanja Rp ' . number_format($total, 0, ',', '.'));
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Checkout gagal: ' . $e->getMessage());
}

header('Location: beli.php');
exit;
