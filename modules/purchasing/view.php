<?php
if (!isset($pdo)) {
    $configPath = __DIR__ . '/../../config/database.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }
}

if (isset($_POST['create_po'])) {
    $supplier_id = $_POST['supplier_id'];
    $product_id = $_POST['product_id'];
    $qty = (float) $_POST['qty'];
    $user_id = $_SESSION['user_id'] ?? 1;

    $pdo->beginTransaction();

    try {
        $stmtPrice = $pdo->prepare("SELECT price_buy FROM products WHERE id = ?");
        $stmtPrice->execute([$product_id]);
        $product = $stmtPrice->fetch();

        if (!$product) {
            throw new Exception("Produk tidak ditemukan.");
        }

        $price = $product['price_buy'];
        $total = $price * $qty;
        $purchase_date = date('Y-m-d');

        $stmtHeader = $pdo->prepare("INSERT INTO purchases (supplier_id, user_id, purchase_date, total_amount, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmtHeader->execute([$supplier_id, $user_id, $purchase_date, $total]);
        $purchase_id = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare("INSERT INTO purchase_items (purchase_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
        $stmtItem->execute([$purchase_id, $product_id, $qty, $price, $total]);

        $pdo->commit();

        echo "<script>
            alert('Purchase Order Berhasil Dibuat!\\nID: PO-" . str_pad($purchase_id, 5, '0', STR_PAD_LEFT) . "\\nMenunggu Approval Finance.'); 
            window.location='index.php?page=purchasing';
        </script>";

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>alert('Gagal membuat PO: " . $e->getMessage() . "');</script>";
    }
}

$pendingPO = 0;
$ongoingPO = 0;
$completedPO = 0;
$totalBills = 0;

if (isset($pdo)) {
    $pendingPO = $pdo->query("SELECT COUNT(*) FROM purchases WHERE status = 'pending'")->fetchColumn();
    $ongoingPO = $pdo->query("SELECT COUNT(*) FROM purchases WHERE status = 'approved'")->fetchColumn();
    $completedPO = $pdo->query("SELECT COUNT(*) FROM purchases WHERE status = 'received'")->fetchColumn();
    $totalBills = $pdo->query("SELECT SUM(total_amount) FROM purchases WHERE status = 'pending'")->fetchColumn() ?: 0;
}

/**
 * Format number to Rupiah currency string
 */
function formatRupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<div class="fade-in space-y-6 container mx-auto px-4 py-8">
    <div
        class="bg-gradient-to-r from-orange-600 to-orange-400 text-white p-6 rounded-2xl shadow-md flex justify-between items-center relative overflow-hidden mb-6">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold flex items-center"><i class="fas fa-shopping-cart mr-3"></i> Purchasing
                (Pengadaan)</h2>
            <p class="text-orange-100 text-sm mt-1">Kelola pesanan ke supplier dan stok masuk</p>
        </div>
        <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
            <i class="fas fa-truck-loading text-9xl"></i>
        </div>
    </div>

    <div class="flex justify-end mb-6">
        <a href="modules/report/cetak_po.php" target="_blank"
            class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg shadow transition-colors flex items-center">
            <i class="fas fa-print mr-2"></i> Cetak Laporan
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-400">
            <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Menunggu Payment</div>
            <div class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($pendingPO) ?></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-400">
            <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Pengiriman On-Going</div>
            <div class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($ongoingPO) ?></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
            <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Selesai (Received)</div>
            <div class="text-2xl font-bold text-gray-800 mt-1"><?= number_format($completedPO) ?></div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-red-400">
            <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Tagihan Pending (Rp)</div>
            <div class="text-xl font-bold text-gray-800 mt-1"><?= formatRupiah($totalBills) ?></div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
        <div class="flex items-center mb-4 text-blue-600">
            <i class="fas fa-plus-circle mr-2 text-lg"></i>
            <h3 class="font-bold text-lg">Buat PO Baru (Quick Order)</h3>
        </div>

        <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end" autocomplete="off">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Supplier</label>
                <select name="supplier_id"
                    class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 outline-none"
                    required>
                    <option value="">-- Pilih Supplier --</option>
                    <?php
                    $stmtSupp = $pdo->query("SELECT * FROM suppliers ORDER BY name ASC");
                    while ($s = $stmtSupp->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="md:col-span-1">
                <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Produk</label>
                <select name="product_id" id="po-item" onchange="calcPO()"
                    class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 outline-none"
                    required>
                    <option value="" data-price="0">-- Pilih Produk --</option>
                    <?php
                    $stmtProd = $pdo->query("SELECT * FROM products ORDER BY name ASC");
                    while ($row = $stmtProd->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='{$row['id']}' data-price='{$row['price_buy']}'>{$row['name']} (Buy: " . formatRupiah($row['price_buy']) . ")</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah</label>
                <input type="number" name="qty" id="po-qty" oninput="calcPO()" min="1" placeholder="0"
                    class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Estimasi Total</label>
                <input type="text" id="po-display-total" placeholder="Rp 0"
                    class="w-full border border-gray-200 bg-gray-100 p-2.5 rounded-lg font-bold text-gray-700 cursor-not-allowed"
                    readonly>
            </div>

            <div class="md:col-span-4 mt-2">
                <button type="submit" name="create_po"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2.5 rounded-lg font-medium transition-colors shadow-lg flex justify-center items-center h-[42px]">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Order
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-800">Daftar Purchase Order Terbaru</h3>
            <span class="text-xs text-gray-500">Menampilkan 10 transaksi terakhir</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b">
                        <th class="py-3 px-6 font-semibold">No. PO</th>
                        <th class="py-3 px-6 font-semibold">Tanggal</th>
                        <th class="py-3 px-6 font-semibold">Supplier</th>
                        <th class="py-3 px-6 font-semibold">Detail Barang</th>
                        <th class="py-3 px-6 font-semibold text-right">Total Nilai</th>
                        <th class="py-3 px-6 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm divide-y divide-gray-50">
                    <?php
                    $sqlList = "SELECT p.*, s.name as supplier_name, 
                                (SELECT COUNT(*) FROM purchase_items WHERE purchase_id = p.id) as item_count,
                                (SELECT SUM(quantity) FROM purchase_items WHERE purchase_id = p.id) as total_qty
                                FROM purchases p 
                                JOIN suppliers s ON p.supplier_id = s.id 
                                ORDER BY p.purchase_date DESC, p.id DESC LIMIT 10";

                    $stmtList = $pdo->query($sqlList);
                    $poList = $stmtList->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($poList)):
                        ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">Belum ada data Purchase Order.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($poList as $po):
                            $statusClass = 'bg-gray-100 text-gray-600';
                            if ($po['status'] == 'pending')
                                $statusClass = 'bg-yellow-100 text-yellow-700';
                            if ($po['status'] == 'approved')
                                $statusClass = 'bg-blue-100 text-blue-700';
                            if ($po['status'] == 'received')
                                $statusClass = 'bg-green-100 text-green-700';
                            if ($po['status'] == 'cancelled')
                                $statusClass = 'bg-red-100 text-red-700';
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-3 px-6 font-mono text-blue-600 font-medium">
                                    PO-<?= str_pad($po['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                <td class="py-3 px-6"><?= date('d M Y', strtotime($po['purchase_date'])) ?></td>
                                <td class="py-3 px-6 font-medium text-gray-800"><?= htmlspecialchars($po['supplier_name']) ?>
                                </td>
                                <td class="py-3 px-6 text-xs text-gray-500">
                                    <?= $po['item_count'] ?> Item(s) | <?= $po['total_qty'] ?> Unit(s)
                                </td>
                                <td class="py-3 px-6 text-right font-bold"><?= formatRupiah($po['total_amount']) ?></td>
                                <td class="py-3 px-6 text-center">
                                    <span
                                        class="<?= $statusClass ?> py-1 px-3 rounded-full text-xs font-bold uppercase tracking-wide">
                                        <?= strtoupper($po['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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
     * Calculate PO total
     */
    function calcPO() {
        const itemSelect = document.getElementById('po-item');
        const qtyInput = document.getElementById('po-qty');

        if (!itemSelect.selectedIndex || itemSelect.selectedIndex < 0) return;

        const price = parseFloat(itemSelect.options[itemSelect.selectedIndex].getAttribute('data-price')) || 0;
        const qty = parseFloat(qtyInput.value) || 0;

        const total = price * qty;

        document.getElementById('po-display-total').value = formatRupiahJS(total);
    }
</script>