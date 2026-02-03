<?php
if (!isset($pdo)) {
    $configPath = __DIR__ . '/../../config/database.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }
}

if (isset($_POST['bayar_po'])) {
    $id_po = $_POST['id_po'];

    $pdo->beginTransaction();

    try {
        $stmtUpdate = $pdo->prepare("UPDATE purchases SET status='received' WHERE id = ?");
        $stmtUpdate->execute([$id_po]);

        $stmtItems = $pdo->prepare("SELECT product_id, quantity FROM purchase_items WHERE purchase_id = ?");
        $stmtItems->execute([$id_po]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $item) {
            $stmtStock = $pdo->prepare("UPDATE products SET stock_gudang = stock_gudang + ? WHERE id = ?");
            $stmtStock->execute([$item['quantity'], $item['product_id']]);
        }

        $pdo->commit();

        echo "<script>
            alert('Pembayaran Berhasil Disetujui!\\nStatus PO: Lunas/Received\\nStok Gudang: Bertambah otomatis.'); 
            window.location='index.php?page=finance';
        </script>";

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>alert('Gagal memproses pembayaran: " . $e->getMessage() . "');</script>";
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

<div class="space-y-8 container mx-auto px-4 py-8 animate-fade-up">
    <div
        class="bg-gradient-to-r from-green-700 to-green-500 text-white p-6 rounded-2xl shadow-md flex justify-between items-center relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold flex items-center"><i class="fas fa-wallet mr-3"></i> Divisi Finance</h2>
            <p class="text-green-100 text-sm mt-1">Approval Pembayaran & Arus Kas</p>
        </div>
        <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
            <i class="fas fa-money-bill-wave text-9xl"></i>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
            <i class="fas fa-bell text-yellow-500 mr-2"></i> Menunggu Persetujuan
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $stmtUnpaid = $pdo->query("SELECT p.*, s.name as supplier_name, 
                                        (SELECT COUNT(*) FROM purchase_items WHERE purchase_id = p.id) as item_count,
                                        (SELECT SUM(quantity) FROM purchase_items WHERE purchase_id = p.id) as total_qty
                                       FROM purchases p 
                                       JOIN suppliers s ON p.supplier_id = s.id
                                       WHERE p.status = 'pending' 
                                       ORDER BY p.purchase_date ASC");
            $unpaidPOs = $stmtUnpaid->fetchAll(PDO::FETCH_ASSOC);

            if (empty($unpaidPOs)) {
                echo "
                <div class='col-span-3 p-8 bg-green-50 border border-green-200 rounded-xl text-center text-green-700'>
                    <i class='fas fa-check-circle text-4xl mb-3 opacity-50'></i><br>
                    <span class='font-bold'>Semua Tagihan Aman!</span><br>
                    Tidak ada PO yang perlu dibayar saat ini.
                </div>";
            }

            foreach ($unpaidPOs as $p) {
                ?>
                <div
                    class="bg-white rounded-xl shadow-md border-l-4 border-red-500 overflow-hidden transform hover:-translate-y-1 transition-all duration-300 group">
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-4">
                            <span
                                class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-1 rounded tracking-wide uppercase">Unpaid
                                Invoice</span>
                            <span
                                class="text-xs text-gray-400 font-mono bg-gray-100 px-2 py-1 rounded">#PO-<?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?></span>
                        </div>

                        <h4 class="text-lg font-bold text-gray-800 mb-1 group-hover:text-blue-600 transition-colors">
                            <?= htmlspecialchars($p['supplier_name']) ?>
                        </h4>
                        <p class="text-sm text-gray-500 mb-4 flex items-center">
                            <i class="far fa-calendar-alt mr-2"></i> <?= date('d M Y', strtotime($p['purchase_date'])) ?>
                            <span class="mx-2">•</span>
                            <i class="fas fa-box mr-1"></i> <?= $p['total_qty'] ?> Unit
                        </p>

                        <div class="flex justify-between items-center border-t border-gray-100 pt-4 mt-2">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase">Total Tagihan</p>
                                <div class="text-red-600 font-bold text-lg"><?= formatRupiah($p['total_amount']) ?></div>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="id_po" value="<?= $p['id'] ?>">
                                <button type="submit" name="bayar_po"
                                    onclick="return confirm('Apakah Anda yakin menyetujui pembayaran ini? Saldo akan berkurang dan Stok akan bertambah.')"
                                    class="bg-gray-900 hover:bg-gray-800 text-white text-sm px-4 py-2 rounded-lg shadow-lg flex items-center transition-colors">
                                    Bayar <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-8">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700">Riwayat Pengeluaran Terakhir</h3>
            <button class="text-xs text-blue-600 hover:underline">Lihat Semua</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-white text-gray-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No Referensi</th>
                        <th class="px-6 py-4 font-semibold">Keterangan Transaksi</th>
                        <th class="px-6 py-4 font-semibold">Tanggal Bayar</th>
                        <th class="px-6 py-4 font-semibold text-right">Nominal Keluar</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    <?php
                    $stmtPaid = $pdo->query("SELECT p.*, s.name as supplier_name 
                                             FROM purchases p 
                                             JOIN suppliers s ON p.supplier_id = s.id
                                             WHERE p.status = 'received' 
                                             ORDER BY p.purchase_date DESC LIMIT 5");
                    $paidPOs = $stmtPaid->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($paidPOs)) {
                        echo "<tr><td colspan='5' class='text-center py-4 text-gray-400'>Belum ada riwayat pembayaran.</td></tr>";
                    }

                    foreach ($paidPOs as $p) {
                        echo "
                        <tr class='hover:bg-gray-50 transition-colors'>
                            <td class='px-6 py-4 font-mono text-gray-500'>PO-" . str_pad($p['id'], 5, '0', STR_PAD_LEFT) . "</td>
                            <td class='px-6 py-4 font-medium text-gray-800'>
                                <div class='flex items-center'>
                                    <div class='h-8 w-8 rounded bg-blue-100 text-blue-600 flex items-center justify-center mr-3'><i class='fas fa-file-invoice-dollar'></i></div>
                                    Pembayaran PO: " . htmlspecialchars($p['supplier_name']) . "
                                </div>
                            </td>
                            <td class='px-6 py-4 text-gray-500'>" . date('d M Y', strtotime($p['purchase_date'])) . "</td>
                            <td class='px-6 py-4 text-right font-bold text-gray-700'>" . formatRupiah($p['total_amount']) . "</td>
                            <td class='px-6 py-4 text-center'>
                                <span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800'>
                                    <i class='fas fa-check-circle mr-1'></i> LUNAS
                                </span>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>