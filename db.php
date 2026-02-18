<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbDir = __DIR__ . '/database';
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $dbDir . '/app.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT NOT NULL CHECK(role IN ("admin","user")),
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        price REAL NOT NULL CHECK(price >= 0),
        stock INTEGER NOT NULL CHECK(stock >= 0),
        image TEXT,
        description TEXT,
        is_deleted INTEGER NOT NULL DEFAULT 0,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT DEFAULT CURRENT_TIMESTAMP
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        total REAL NOT NULL CHECK(total >= 0),
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        quantity INTEGER NOT NULL CHECK(quantity > 0),
        unit_price REAL NOT NULL CHECK(unit_price >= 0),
        line_total REAL NOT NULL CHECK(line_total >= 0),
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id)
    )');

    $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count === 0) {
        $ins = $pdo->prepare('INSERT INTO users (username,password,role) VALUES (?,?,?)');
        $ins->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        $ins->execute(['siswa', password_hash('siswa123', PASSWORD_DEFAULT), 'user']);
    }

    $pCount = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($pCount === 0) {
        $insP = $pdo->prepare('INSERT INTO products (name, category, price, stock, image, description) VALUES (?,?,?,?,?,?)');
        $insP->execute(['Apel Fuji', 'Buah', 18000, 20, 'https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?q=80&w=800', 'Apel segar premium.']);
        $insP->execute(['Jeruk Medan', 'Buah', 14000, 15, 'https://images.unsplash.com/photo-1580052614034-c55d20bfee3b?q=80&w=800', 'Jeruk manis cocok untuk jus.']);
        $insP->execute(['Pisang Cavendish', 'Buah', 22000, 0, 'https://images.unsplash.com/photo-1574226516831-e1dff420e37f?q=80&w=800', 'Pisang pilihan kualitas ekspor.']);
    }

    return $pdo;
}
