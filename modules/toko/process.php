<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php?page=login');
    exit;
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add_sale') {
    try {
        $product_id = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 0;
        $price = $_POST['price'] ?? 0;
        $user_id = $_SESSION['user_id'];

        if (!$product_id || $quantity <= 0 || $price <= 0) {
            throw new Exception("Data tidak valid. Mohon lengkapi form.");
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT name, stock_toko FROM products WHERE id = ? FOR UPDATE");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception("Produk tidak ditemukan.");
        }

        if ($product['stock_toko'] < $quantity) {
            throw new Exception("Stok tidak mencukupi. Sisa stok: " . $product['stock_toko']);
        }

        $total_amount = $quantity * $price;
        $stmt = $pdo->prepare("INSERT INTO sales (user_id, total_amount, payment_method, status, created_at) VALUES (?, ?, 'cash', 'completed', NOW())");
        $stmt->execute([$user_id, $total_amount]);
        $sale_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$sale_id, $product_id, $quantity, $price, $total_amount]);

        $stmt = $pdo->prepare("UPDATE products SET stock_toko = stock_toko - ? WHERE id = ?");
        $stmt->execute([$quantity, $product_id]);

        $stmt = $pdo->prepare("INSERT INTO inventory_logs (product_id, user_id, type, quantity, note, created_at) VALUES (?, ?, 'out_sale', ?, ?, NOW())");
        $sale_note = "Penjualan #INV-" . str_pad($sale_id, 4, '0', STR_PAD_LEFT);
        $stmt->execute([$product_id, $user_id, $quantity, $sale_note]);

        $pdo->commit();

        $_SESSION['success'] = "Transaksi berhasil! Total: Rp " . number_format($total_amount, 0, ',', '.');
        header('Location: ../../index.php?page=toko');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Gagal: " . $e->getMessage();
        header('Location: ../../index.php?page=toko');
        exit;
    }
} else {
    header('Location: ../../index.php?page=toko');
    exit;
}
