<?php
require_once __DIR__ . '/../functions.php';
function render_header(string $title, string $active = ''): void
{
    $user = current_user();
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="description" content="Aplikasi CRUD buah dengan fitur login, manajemen stok, dan halaman beli.">
      <title><?= e($title) ?></title>
      <link rel="stylesheet" href="app.css">
    </head>
    <body>
      <header>
        <nav class="navbar" aria-label="Navigasi utama">
            <strong>CRUD Buah Sekolah</strong>
            <?php if ($user): ?>
            <ul class="nav-links">
              <li><a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a></li>
              <li><a class="<?= $active === 'products' ? 'active' : '' ?>" href="products.php">Data Barang</a></li>
              <li><a class="<?= $active === 'beli' ? 'active' : '' ?>" href="beli.php">BELI</a></li>
              <li><a href="logout.php">Logout (<?= e($user['username']) ?>)</a></li>
            </ul>
            <?php endif; ?>
        </nav>
      </header>
      <main>
    <?php
}

function render_footer(): void
{
    echo '</main><footer>Project CRUD Web Programming</footer></body></html>';
}
