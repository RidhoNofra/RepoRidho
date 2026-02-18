<?php
require_once __DIR__ . '/partials/layout.php';
require_login();
$user = current_user();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$where = 'WHERE name LIKE :q';
$params = [':q' => '%' . $q . '%'];

$countStmt = db()->prepare("SELECT COUNT(*) FROM products {$where}");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT * FROM products {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset";
$stmt = db()->prepare($sql);
$stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

render_header('Data Barang', 'products');
$success = flash('success');
$error = flash('error');
?>
<section class="card">
  <h1>Data Barang/Buah</h1>
  <?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="get" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;">
    <div style="flex:1;min-width:220px;">
      <label for="q">Filter nama barang</label>
      <input id="q" name="q" value="<?= e($q) ?>" placeholder="Cari produk...">
    </div>
    <button type="submit">Cari</button>
  </form>
  <?php if ($user['role'] === 'admin'): ?>
    <p><a class="btn btn-success" href="product_form.php">+ Tambah Barang</a></p>
  <?php endif; ?>

  <div style="overflow-x:auto;">
    <table>
      <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= e($p['name']) ?></td>
          <td><?= e($p['category']) ?></td>
          <td>Rp <?= number_format((float)$p['price'], 0, ',', '.') ?></td>
          <td><?= (int)$p['stock'] ?></td>
          <td><?= $p['is_deleted'] ? '<span class="badge">Terhapus</span>' : '<span class="badge">Aktif</span>' ?></td>
          <td>
            <?php if ($user['role'] === 'admin'): ?>
              <a class="btn btn-secondary" href="product_form.php?id=<?= (int)$p['id'] ?>">Edit</a>
              <?php if ((int)$p['is_deleted'] === 0): ?>
                <a class="btn btn-danger" href="product_delete.php?id=<?= (int)$p['id'] ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
              <?php else: ?>
                <a class="btn btn-success" href="product_restore.php?id=<?= (int)$p['id'] ?>" onclick="return confirm('Pulihkan data?')">Undo</a>
              <?php endif; ?>
            <?php else: ?>
              <span class="small">Read only</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p class="small">Halaman <?= $page ?> / <?= $totalPages ?></p>
</section>
<?php render_footer(); ?>
