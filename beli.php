<?php
require_once __DIR__ . '/partials/layout.php';
require_login();

$products = db()->query('SELECT * FROM products WHERE is_deleted = 0 ORDER BY name')->fetchAll();
$success = flash('success');
$error = flash('error');
render_header('BELI Barang/Buah', 'beli');
?>
<section class="card">
  <h1>Catalog & BELI</h1>
  <?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <p>Pilih jumlah barang, maka harga total langsung tampil.</p>
</section>
<form action="order_submit.php" method="post" class="grid" id="order-form">
<?php foreach ($products as $p): ?>
  <article class="card" aria-label="Produk <?= e($p['name']) ?>">
    <img class="catalog" src="<?= e($p['image'] ?: 'https://via.placeholder.com/400x250') ?>" alt="Gambar <?= e($p['name']) ?>" loading="lazy">
    <h2><?= e($p['name']) ?></h2>
    <p class="small">Kategori: <?= e($p['category']) ?></p>
    <p>Harga: <b>Rp <?= number_format((float)$p['price'], 0, ',', '.') ?></b></p>
    <?php if ((int)$p['stock'] === 0): ?>
      <p class="stock-empty">Stock habis</p>
    <?php else: ?>
      <label for="qty-<?= (int)$p['id'] ?>">Jumlah (maks <?= (int)$p['stock'] ?>)</label>
      <input id="qty-<?= (int)$p['id'] ?>" type="number" min="0" max="<?= (int)$p['stock'] ?>" value="0" name="qty[<?= (int)$p['id'] ?>]" data-price="<?= (float)$p['price'] ?>" class="qty-input">
    <?php endif; ?>
  </article>
<?php endforeach; ?>
  <section class="card" style="grid-column:1/-1;">
    <h2>Ringkasan Belanja</h2>
    <p>Total: <b id="total-price">Rp 0</b></p>
    <button type="submit">Checkout</button>
  </section>
</form>
<script>
const formatRupiah = n => new Intl.NumberFormat('id-ID').format(n);
const totalEl = document.getElementById('total-price');
const inputs = document.querySelectorAll('.qty-input');
function recalc(){
  let total = 0;
  inputs.forEach(i => total += (parseFloat(i.dataset.price) || 0) * (parseInt(i.value || 0, 10)));
  totalEl.textContent = 'Rp ' + formatRupiah(total);
}
inputs.forEach(i => i.addEventListener('input', recalc));
recalc();
</script>
<?php render_footer(); ?>
