<?php
if (!isset($pdo)) {
    $configPath = __DIR__ . '/../../config/database.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }
}

if (isset($_POST['transaksi_baru'])) {
    $product_id = $_POST['item_id'];
    $qty = (float) $_POST['qty'];
    $user_id = $_SESSION['user_id'] ?? 1;

    $pdo->beginTransaction();

    try {
        $stmtCheck = $pdo->prepare("SELECT name, stock_toko, price_sell FROM products WHERE id = ?");
        $stmtCheck->execute([$product_id]);
        $product = $stmtCheck->fetch();

        if (!$product) {
            throw new Exception("Produk tidak ditemukan.");
        }

        if ($product['stock_toko'] < $qty) {
            throw new Exception("Stok tidak mencukupi! Sisa stok: " . $product['stock_toko']);
        }

        $stmtUpdate = $pdo->prepare("UPDATE products SET stock_toko = stock_toko - ? WHERE id = ?");
        $stmtUpdate->execute([$qty, $product_id]);

        $total_price = $product['price_sell'] * $qty;
        $stmtSale = $pdo->prepare("INSERT INTO sales (user_id, total_amount, status) VALUES (?, ?, 'completed')");
        $stmtSale->execute([$user_id, $total_price]);
        $sale_id = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmtItem->execute([$sale_id, $product_id, $qty, $product['price_sell'], $total_price]);

        $pdo->commit();

        echo "<script>
            alert('Transaksi Berhasil! Stok telah dikurangi.'); 
            window.location='index.php?page=toko';
        </script>";

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>alert('GAGAL: " . $e->getMessage() . "');</script>";
    }
}

/**
 * Format number to Rupiah currency string
 */
function formatRupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<div class="animate-fade-up h-full flex flex-col md:flex-row gap-6 container mx-auto px-4 py-8">

    <div class="w-full md:w-2/3 flex flex-col gap-6">
        <div
            class="bg-gradient-to-r from-blue-700 to-blue-500 text-white p-6 rounded-2xl shadow-md flex justify-between items-center relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-2xl font-bold flex items-center"><i class="fas fa-store mr-3"></i> Kasir Toko
                </h2>
                <p class="text-blue-100 text-sm mt-1">Sistem Point of Sales (POS) Terintegrasi Gudang</p>
            </div>
            <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
                <i class="fas fa-shopping-bag text-9xl"></i>
            </div>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex-1">
            <h3 class="text-gray-800 font-bold mb-6 pb-2 border-b">Input Transaksi Baru</h3>

            <form method="POST" class="space-y-6" autocomplete="off">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Produk Kain</label>
                    <div class="relative">
                        <select id="sale-item" name="item_id" onchange="autoCalculateTotal()"
                            class="block w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-xl bg-gray-50 border shadow-sm transition-all"
                            required>
                            <option value="" data-price="0">-- Pilih Barang dari Toko --</option>
                            <?php
                            $stmtProds = $pdo->query("SELECT * FROM products WHERE stock_toko > 0 ORDER BY name ASC");
                            while ($p = $stmtProds->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$p['id']}' data-price='{$p['price_sell']}'>{$p['name']} (Sisa Stok: {$p['stock_toko']}) - " . formatRupiah($p['price_sell']) . "/{$p['unit']}</option>";
                            }
                            ?>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                        <div class="relative">
                            <input type="number" name="qty" id="sale-qty" oninput="autoCalculateTotal()" min="0.1"
                                step="0.1"
                                class="block w-full pl-4 py-3 rounded-xl border border-gray-300 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 shadow-sm"
                                placeholder="0" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estimasi Total Harga</label>
                        <div class="relative">
                            <input type="text" id="display-total"
                                class="block w-full pl-4 py-3 rounded-xl border border-gray-300 bg-gray-100 font-bold text-gray-800 cursor-not-allowed"
                                placeholder="Rp 0" readonly>
                        </div>
                    </div>
                </div>

                <button type="submit" name="transaksi_baru"
                    class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 rounded-xl shadow-lg transform hover:scale-[1.01] transition-all duration-200 flex justify-center items-center mt-4">
                    <i class="fas fa-print mr-2"></i> Proses & Simpan Transaksi
                </button>
            </form>
        </div>
    </div>

    <div class="w-full md:w-1/3 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col h-[600px]">
        <div class="p-5 border-b border-gray-100 bg-gray-50 rounded-t-2xl flex justify-between items-center">
            <h3 class="font-bold text-gray-700">Feed Transaksi</h3>
            <div class="flex items-center gap-2">
                <a href="modules/report/cetak_transaksi.php" target="_blank"
                    class="text-xs bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded-lg transition-colors">
                    <i class="fas fa-print mr-1"></i> Cetak
                </a>
                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full animate-pulse">Live</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar">
            <?php
            $sqlHist = "SELECT s.id, s.sale_date, s.total_amount, p.name as product_name, si.quantity 
                        FROM sales s
                        JOIN sale_items si ON s.id = si.sale_id
                        JOIN products p ON si.product_id = p.id
                        ORDER BY s.sale_date DESC LIMIT 10";
            $stmtHist = $pdo->query($sqlHist);
            $history = $stmtHist->fetchAll(PDO::FETCH_ASSOC);

            if (empty($history)) {
                echo "<div class='text-center text-gray-400 mt-10 text-sm'>Belum ada transaksi hari ini.</div>";
            }

            foreach ($history as $s) {
                ?>
                <div
                    class='p-4 border border-gray-100 rounded-xl bg-white hover:shadow-md transition-shadow relative group'>
                    <div class='flex justify-between items-start'>
                        <div>
                            <div class='text-[10px] text-gray-400 font-mono mb-1 uppercase'>
                                #TRX-<?= str_pad($s['id'], 5, '0', STR_PAD_LEFT) ?></div>
                            <h4 class='font-bold text-gray-800 text-sm line-clamp-1'>
                                <?= htmlspecialchars($s['product_name']) ?>
                            </h4>
                            <div class='text-xs text-gray-500 mt-1 flex items-center'>
                                <i class='fas fa-cube mr-1 text-[10px]'></i> <?= $s['quantity'] ?> Unit
                            </div>
                        </div>
                        <div class='text-right'>
                            <div class='font-bold text-blue-600 text-sm'><?= formatRupiah($s['total_amount']) ?></div>
                            <div class='text-[10px] text-gray-400 mt-1'><?= date('H:i', strtotime($s['sale_date'])) ?></div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="p-3 bg-gray-50 rounded-b-2xl border-t border-gray-100 text-center">
            <p class="text-[10px] text-gray-400">Data terintegrasi real-time dengan Gudang</p>
        </div>
    </div>
</div>

<script>
    /**
     * Formatting number to IDR currency
     */
    function formatRupiahJS(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    }

    /**
     * Calculate Sales Total
     */
    function autoCalculateTotal() {
        const itemSelect = document.getElementById('sale-item');
        const qtyInput = document.getElementById('sale-qty');

        const price = parseFloat(itemSelect.options[itemSelect.selectedIndex].getAttribute('data-price')) || 0;
        const qty = parseFloat(qtyInput.value) || 0;

        const total = price * qty;

        document.getElementById('display-total').value = formatRupiahJS(total);
    }
</script>