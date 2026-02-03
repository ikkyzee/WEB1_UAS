<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../../config/database.php';
}

$stmt = $pdo->query("SELECT p.code, p.name, p.stock_toko, p.unit, p.category 
                     FROM products p 
                     ORDER BY p.name ASC");
$tokoStock = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmtLog = $pdo->query("SELECT il.*, p.name as product_name, p.code as product_code, u.full_name as sender 
                        FROM inventory_logs il
                        JOIN products p ON il.product_id = p.id
                        JOIN users u ON il.user_id = u.id
                        WHERE il.type = 'transfer_to_toko'
                        ORDER BY il.created_at DESC
                        LIMIT 50");
$inboundLogs = $stmtLog->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mx-auto px-4 py-8">

    <div
        class="bg-gradient-to-r from-blue-600 to-blue-400 text-white p-6 rounded-2xl shadow-md flex justify-between items-center relative overflow-hidden mb-6">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold flex items-center"><i class="fas fa-box-open mr-3"></i> Stok Toko</h2>
            <p class="text-blue-100 text-sm mt-1">Monitor stok tersedia dan riwayat penerimaan barang dari gudang</p>
        </div>
        <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
            <i class="fas fa-store text-9xl"></i>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div
                class="card border-0 shadow-sm rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white transform hover:scale-105 transition-transform duration-300">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-blue-100 opacity-80 text-sm font-medium uppercase tracking-wider">Total
                                Item Toko</p>
                            <h3 class="fw-bold mb-0 text-3xl"><?= count($tokoStock) ?> <span
                                    class="text-sm font-normal text-blue-200">SKU</span></h3>
                        </div>
                        <div class="bg-white/20 p-3 rounded-lg">
                            <i class="fas fa-tshirt text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-xl bg-white border-l-4 border-green-500">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-gray-500 text-sm font-medium uppercase tracking-wider">Penerimaan Hari
                                Ini</p>
                            <?php
                            $todayDate = date('Y-m-d');
                            $stmtToday = $pdo->prepare("SELECT SUM(quantity) FROM inventory_logs 
                                                            WHERE type = 'transfer_to_toko' 
                                                            AND DATE(created_at) = ?");
                            $stmtToday->execute([$todayDate]);
                            $todayInbound = $stmtToday->fetchColumn() ?: 0;
                            ?>
                            <h3 class="fw-bold mb-0 text-3xl text-gray-800"><?= number_format($todayInbound) ?> <span
                                    class="text-sm font-normal text-gray-400">Unit</span></h3>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg text-green-600">
                            <i class="fas fa-truck-loading text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div
                class="card border-0 shadow-sm rounded-xl bg-white h-100 d-flex align-items-center justify-content-center p-4">
                <div class="text-center text-gray-400">
                    <i class="fas fa-chart-line mb-2 text-2xl"></i>
                    <p class="text-sm">Analisa Stok (Coming Soon)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm rounded-xl h-100 overflow-hidden">
                <div
                    class="card-header bg-white py-4 px-4 border-0 border-b-2 border-gray-100 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-gray-800">Stok Tersedia</h5>
                        <p class="text-xs text-gray-500 mb-0">Inventory Real-time di Toko</p>
                    </div>
                    <div class="relative">
                        <input type="text" id="searchStock"
                            class="form-control form-control-sm ps-5 rounded-pill border-gray-200 bg-gray-50 focus:bg-white transition-all"
                            placeholder="Cari barang...">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-xs"></i>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="stockTable">
                            <thead class="bg-gray-50 sticky-top text-gray-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="ps-4 py-3">Nama Produk</th>
                                    <th class="py-3">Kategori</th>
                                    <th class="text-center py-3">Jumlah Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (empty($tokoStock)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted"><i
                                                class="fas fa-box-open mb-2 text-2xl d-block opacity-30"></i>Belum ada data
                                            barang.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($tokoStock as $s): ?>
                                        <tr class="transition-colors hover:bg-blue-50/50">
                                            <td class="ps-4 py-3">
                                                <div class="fw-bold text-gray-800"><?= htmlspecialchars($s['name']) ?></div>
                                                <div class="text-xs text-gray-400 font-mono mt-0.5">
                                                    <?= htmlspecialchars($s['code']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <?= htmlspecialchars($s['category']) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div
                                                    class="inline-flex items-center px-3 py-1 rounded-lg <?= $s['stock_toko'] > 0 ? 'bg-blue-50 text-blue-700' : 'bg-red-50 text-red-700' ?>">
                                                    <span class="font-bold mr-1"><?= number_format($s['stock_toko']) ?></span>
                                                    <span class="text-xs opacity-70"><?= $s['unit'] ?></span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card border-0 shadow-sm rounded-xl h-100 overflow-hidden">
                <div
                    class="card-header bg-white py-4 px-4 border-0 border-b-2 border-green-50 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-gray-800">Riwayat Masuk</h5>
                        <p class="text-xs text-gray-500 mb-0">Log penerimaan dari Gudang</p>
                    </div>
                    <span class="badge bg-green-100 text-green-700 rounded-pill px-3 py-1 text-xs">Update Terbaru</span>
                </div>
                <div class="px-4 py-2 bg-gray-50 border-b border-gray-100">
                    <div class="relative">
                        <input type="text" id="searchInbound"
                            class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-200 text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 transition-colors"
                            placeholder="Filter riwayat...">
                        <i class="fas fa-filter absolute left-3 top-3 text-gray-400 text-xs"></i>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="list-group list-group-flush" id="inboundList"
                        style="max-height: 600px; overflow-y: auto;">
                        <?php if (empty($inboundLogs)): ?>
                            <div class="text-center py-10">
                                <i class="far fa-clipboard text-4xl text-gray-200 mb-3"></i>
                                <p class="text-muted text-sm">Belum ada riwayat penerimaan.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($inboundLogs as $log): ?>
                                <div
                                    class="list-group-item p-4 border-b border-gray-50 hover:bg-green-50/30 transition-colors group inbound-item">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0 group-hover:bg-green-200 transition-colors">
                                                <i class="fas fa-arrow-down"></i>
                                            </div>
                                            <div>
                                                <h6 class="font-bold text-gray-800 text-sm leading-tight product-name">
                                                    <?= htmlspecialchars($log['product_name']) ?>
                                                </h6>
                                                <span
                                                    class="text-xs text-gray-400 font-mono"><?= htmlspecialchars($log['product_code']) ?></span>
                                            </div>
                                        </div>
                                        <span class="badge bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Selesai</span>
                                    </div>

                                    <div class="ml-13 pl-10 border-l-2 border-gray-100 ml-5">
                                        <div class="flex justify-between items-baseline mb-1">
                                            <span class="text-sm font-bold text-gray-700">
                                                + <?= number_format($log['quantity']) ?> <span
                                                    class="text-xs font-normal text-gray-500">Unit</span>
                                            </span>
                                            <span
                                                class="text-xs text-gray-400"><?= date('d/m/y H:i', strtotime($log['created_at'])) ?></span>
                                        </div>

                                        <div class="flex items-center text-xs text-gray-500 mb-2">
                                            <i class="fas fa-user-circle mr-1.5 opacity-70"></i>
                                            <span>Sender: <?= htmlspecialchars($log['sender']) ?></span>
                                        </div>

                                        <?php if (!empty($log['note'])): ?>
                                            <div class="bg-yellow-50 rounded-lg p-2.5 border border-yellow-100 mt-2">
                                                <div class="flex items-start gap-2">
                                                    <i class="fas fa-sticky-note text-yellow-500 text-xs mt-0.5"></i>
                                                    <p class="text-xs text-gray-700 italic leading-relaxed m-0 log-note">
                                                        "<?= htmlspecialchars($log['note']) ?>"</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        /**
         * Search Stock Functionality
         */
        const searchStock = document.getElementById('searchStock');
        const stockTable = document.getElementById('stockTable');
        if (searchStock && stockTable) {
            searchStock.addEventListener('keyup', function () {
                const filter = this.value.toLowerCase();
                const rows = stockTable.getElementsByTagName('tr');
                for (let i = 1; i < rows.length; i++) {
                    const cells = rows[i].getElementsByTagName('td');
                    if (cells.length > 0) {
                        const name = cells[0].textContent.toLowerCase();
                        const category = cells[1].textContent.toLowerCase();
                        if (name.includes(filter) || category.includes(filter)) {
                            rows[i].style.display = '';
                        } else {
                            rows[i].style.display = 'none';
                        }
                    }
                }
            });
        }

        /**
         * Search Inbound History Functionality
         */
        const searchInbound = document.getElementById('searchInbound');
        const inboundItems = document.querySelectorAll('.inbound-item');
        if (searchInbound && inboundItems.length > 0) {
            searchInbound.addEventListener('keyup', function () {
                const filter = this.value.toLowerCase();
                inboundItems.forEach(item => {
                    const productName = item.querySelector('.product-name').textContent.toLowerCase();
                    const note = item.querySelector('.log-note') ? item.querySelector('.log-note').textContent.toLowerCase() : '';

                    if (productName.includes(filter) || note.includes(filter)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
    });
</script>