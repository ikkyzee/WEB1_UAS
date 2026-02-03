<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = $_SESSION['user_id'] ?? 1;

    try {
        $pdo->beginTransaction();

        if ($action === 'add_product') {
            $code = $_POST['code'];
            $name = $_POST['name'];
            $supplier_id = $_POST['supplier_id'];
            $category = $_POST['category'] ?? '-';
            $unit = $_POST['unit'] ?? 'Roll';
            $price_buy = floatval($_POST['price_buy']);
            $price_sell = floatval($_POST['price_sell']);
            $initial_stock = floatval($_POST['initial_stock'] ?? 0);

            if (empty($code) || empty($name) || empty($supplier_id)) {
                throw new Exception("Kode, Nama, dan Supplier wajib diisi.");
            }

            $check = $pdo->prepare("SELECT COUNT(*) FROM products WHERE code = ?");
            $check->execute([$code]);
            if ($check->fetchColumn() > 0) {
                throw new Exception("Kode Kain ($code) sudah ada!");
            }

            $sql = "INSERT INTO products (code, name, category, unit, price_buy, price_sell, supplier_id, stock_gudang, stock_toko) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$code, $name, $category, $unit, $price_buy, $price_sell, $supplier_id, $initial_stock]);

            $new_product_id = $pdo->lastInsertId();

            if ($initial_stock > 0) {
                $stmtLog = $pdo->prepare("INSERT INTO inventory_logs (product_id, user_id, type, quantity, note) VALUES (?, ?, 'adjustment_plus', ?, 'Stok Awal Produk Baru')");
                $stmtLog->execute([$new_product_id, $user_id, $initial_stock]);
            }

            $_SESSION['success'] = "Produk Baru Berhasil Ditambahkan: $name";

        } elseif ($action === 'inbound') {
            $product_id = $_POST['product_id'];
            $qty = floatval($_POST['qty']);
            $po_id = !empty($_POST['po_id']) ? $_POST['po_id'] : null;
            $note = $_POST['note'] ?? 'Barang Masuk Manual';

            if ($qty <= 0) {
                throw new Exception("Jumlah harus lebih dari 0");
            }

            $stmt = $pdo->prepare("UPDATE products SET stock_gudang = stock_gudang + ? WHERE id = ?");
            $stmt->execute([$qty, $product_id]);

            $stmt = $pdo->prepare("INSERT INTO inventory_logs (product_id, user_id, type, quantity, note) VALUES (?, ?, 'in_purchase', ?, ?)");
            $stmt->execute([$product_id, $user_id, $qty, $note]);

            $stmtNew = $pdo->prepare("SELECT stock_gudang, unit FROM products WHERE id = ?");
            $stmtNew->execute([$product_id]);
            $updated = $stmtNew->fetch(PDO::FETCH_ASSOC);
            $newStock = $updated ? $updated['stock_gudang'] : 0;
            $unitLabel = $updated ? $updated['unit'] : '';

            $_SESSION['success'] = "Stok berhasil ditambahkan. Total stok sekarang: " . number_format($newStock) . " " . $unitLabel;

        } elseif ($action === 'transfer') {
            $product_id = $_POST['product_id'];
            $qty = floatval($_POST['qty']);
            $note = $_POST['note'] ?? 'Transfer ke Toko';

            if ($qty <= 0) {
                throw new Exception("Jumlah harus lebih dari 0");
            }

            $stmt = $pdo->prepare("SELECT stock_gudang FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $currentStock = $stmt->fetchColumn();

            if ($currentStock < $qty) {
                throw new Exception("Stok Gudang tidak mencukupi! Sisa: " . $currentStock);
            }

            $stmt = $pdo->prepare("UPDATE products SET stock_gudang = stock_gudang - ?, stock_toko = stock_toko + ? WHERE id = ?");
            $stmt->execute([$qty, $qty, $product_id]);

            $stmt = $pdo->prepare("INSERT INTO inventory_logs (product_id, user_id, type, quantity, note) VALUES (?, ?, 'transfer_to_toko', ?, ?)");
            $stmt->execute([$product_id, $user_id, $qty, $note]);

            $stmtNew = $pdo->prepare("SELECT stock_gudang, stock_toko, unit FROM products WHERE id = ?");
            $stmtNew->execute([$product_id]);
            $updated = $stmtNew->fetch(PDO::FETCH_ASSOC);

            $_SESSION['success'] = "Stok berhasil dikirim. Gudang: " . number_format($updated['stock_gudang']) . ", Toko: " . number_format($updated['stock_toko']);

        } elseif ($action === 'edit_product') {
            $id = $_POST['id'];
            $code = $_POST['code'];
            $name = $_POST['name'];
            $supplier_id = $_POST['supplier_id'];
            $category = $_POST['category'];
            $unit = $_POST['unit'];
            $price_buy = floatval($_POST['price_buy']);
            $price_sell = floatval($_POST['price_sell']);

            if (empty($code) || empty($name) || empty($supplier_id)) {
                throw new Exception("Kode, Nama, dan Supplier wajib diisi.");
            }

            $check = $pdo->prepare("SELECT COUNT(*) FROM products WHERE code = ? AND id != ?");
            $check->execute([$code, $id]);
            if ($check->fetchColumn() > 0) {
                throw new Exception("Kode Kain ($code) sudah digunakan produk lain!");
            }

            $sql = "UPDATE products SET code=?, name=?, category=?, unit=?, price_buy=?, price_sell=?, supplier_id=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$code, $name, $category, $unit, $price_buy, $price_sell, $supplier_id, $id]);

            $_SESSION['success'] = "Data Produk Berhasil Diperbaharui.";

        } elseif ($action === 'delete_product') {
            $id = $_POST['id'];

            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);

            $_SESSION['success'] = "Produk Berhasil Dihapus.";
        }

        $pdo->commit();
        header("Location: ../../index.php?page=gudang");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Gagal: " . $e->getMessage();
        header("Location: ../../index.php?page=gudang");
        exit;
    }
} else {
    header("Location: ../../index.php?page=gudang");
    exit;
}
