<?php
require_once __DIR__ . '/partials/layout.php';
require_login();
$user = current_user();
$success = flash('success');

$totalProducts = (int) db()->query('SELECT COUNT(*) FROM products WHERE is_deleted = 0')->fetchColumn();
$outStock = (int) db()->query('SELECT COUNT(*) FROM products WHERE is_deleted = 0 AND stock = 0')->fetchColumn();
$totalOrders = (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();

render_header('Dashboard CRUD Buah', 'dashboard');
?>
<section class="card">
  <h1>Halo, <?= e($user['username']) ?> 👋</h1>
  <p>Role Anda: <span class="badge"><?= e($user['role']) ?></span></p>
  <?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
  <p>Gunakan menu <b>Data Barang</b> untuk CRUD dan menu <b>BELI</b> untuk transaksi.</p>
</section>
<section class="grid" aria-label="Ringkasan data">
  <article class="card"><h2><?= $totalProducts ?></h2><p>Produk aktif</p></article>
  <article class="card"><h2><?= $outStock ?></h2><p>Stok habis</p></article>
  <article class="card"><h2><?= $totalOrders ?></h2><p>Total transaksi</p></article>
</section>
<?php render_footer(); ?>
