<?php
require_once __DIR__ . '/partials/layout.php';
require_login();
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $id > 0;

$product = [
    'name' => '', 'category' => 'Buah', 'price' => '', 'stock' => '', 'image' => '', 'description' => ''
];

if ($editing) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        flash('error', 'Produk tidak ditemukan.');
        header('Location: products.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'Buah');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($name === '' || $price < 0 || $stock < 0) {
        flash('error', 'Data tidak valid. Pastikan semua field wajib terisi dengan benar.');
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }

    try {
        $upload = upload_image($_FILES['image'] ?? null);
        if ($editing) {
            $sql = 'UPDATE products SET name=?, category=?, price=?, stock=?, description=?, updated_at=CURRENT_TIMESTAMP';
            $params = [$name, $category, $price, $stock, $description];
            if ($upload) {
                $sql .= ', image=?';
                $params[] = $upload;
            }
            $sql .= ' WHERE id=?';
            $params[] = $id;
            db()->prepare($sql)->execute($params);
            flash('success', 'Produk berhasil diupdate.');
        } else {
            $image = $upload ?: 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?q=80&w=800';
            db()->prepare('INSERT INTO products (name, category, price, stock, image, description) VALUES (?,?,?,?,?,?)')
               ->execute([$name, $category, $price, $stock, $image, $description]);
            flash('success', 'Produk berhasil ditambahkan.');
        }
        header('Location: products.php');
        exit;
    } catch (RuntimeException $ex) {
        flash('error', $ex->getMessage());
    }
}

render_header($editing ? 'Edit Produk' : 'Tambah Produk', 'products');
$error = flash('error');
?>
<section class="card">
  <h1><?= $editing ? 'Edit' : 'Tambah' ?> Produk</h1>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label for="name">Nama barang/buah</label>
    <input id="name" name="name" required minlength="3" value="<?= e((string)$product['name']) ?>">

    <label for="category">Kategori</label>
    <select id="category" name="category" required>
      <option value="Buah" <?= $product['category'] === 'Buah' ? 'selected' : '' ?>>Buah</option>
      <option value="Sayur" <?= $product['category'] === 'Sayur' ? 'selected' : '' ?>>Sayur</option>
      <option value="Lainnya" <?= $product['category'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
    </select>

    <label for="price">Harga (Rp)</label>
    <input id="price" name="price" type="number" required min="0" step="100" value="<?= e((string)$product['price']) ?>">

    <label for="stock">Stok</label>
    <input id="stock" name="stock" type="number" required min="0" max="9999" value="<?= e((string)$product['stock']) ?>">

    <label for="image">Upload gambar</label>
    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" aria-label="Upload gambar produk">

    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3"><?= e((string)$product['description']) ?></textarea>

    <button style="margin-top:12px" type="submit">Simpan</button>
    <a class="btn btn-secondary" href="products.php">Kembali</a>
  </form>
</section>
<?php render_footer(); ?>
