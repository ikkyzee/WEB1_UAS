<?php
if (!isset($pdo)) {
    $configPath = __DIR__ . '/../../config/database.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }
}

$products = [];
if (isset($pdo)) {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM products LIKE 'supplier_id'")->fetchAll();
        if (count($cols) == 0) {
            $pdo->exec("ALTER TABLE products ADD COLUMN supplier_id INT NULL AFTER name");
            $pdo->exec("ALTER TABLE products ADD CONSTRAINT fk_product_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL");
        }

        $search = $_GET['search'] ?? '';
        $sql = "SELECT p.*, s.name as supplier_name 
                FROM products p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id";

        $params = [];
        if (!empty($search)) {
            $sql .= " WHERE p.name LIKE ? OR p.code LIKE ? OR s.name LIKE ?";
            $params = ["%$search%", "%$search%", "%$search%"];
        }

        $sql .= " ORDER BY p.id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}
?>

<style>
    body {
        background-color: #f8f9fa;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-top: 1rem;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #343a40;
    }

    .btn-purple {
        background-color: #9f7aea;
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
        box-shadow: 0 4px 6px rgba(159, 122, 234, 0.25);
    }

    .btn-purple:hover {
        background-color: #805ad5;
        color: white;
        transform: translateY(-1px);
    }

    .btn-outline-purple {
        background-color: transparent;
        border: 2px solid #9f7aea;
        color: #9f7aea;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-outline-purple:hover {
        background-color: #9f7aea;
        color: white;
    }

    .card-clean {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
        border: none;
        padding: 0;
        overflow: hidden;
    }

    .table-clean {
        width: 100%;
        margin-bottom: 0;
    }

    .table-clean thead th {
        background-color: white;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f3f5;
        text-align: left;
    }

    .table-clean tbody td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        font-size: 0.95rem;
        color: #495057;
        border-bottom: 1px solid #f8f9fa;
        font-weight: 600;
    }

    .table-clean tbody tr:hover {
        background-color: #fcfcfc;
    }

    .text-stock-low {
        color: #e63946;
    }

    .badge-stock {
        display: inline-block;
        padding: 0.25em 0.6em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
    }

    .badge-gudang {
        background-color: #e2e8f0;
        color: #4a5568;
    }

    .badge-toko {
        background-color: #bee3f8;
        color: #2b6cb0;
    }

    .alert-floating {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        min-width: 300px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        animation: fade-in-down 0.5s ease-out;
    }

    @keyframes fade-in-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="container mx-auto px-4 py-8">

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show alert-floating" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-floating" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div
        class="bg-gradient-to-r from-purple-700 to-purple-500 text-white p-6 rounded-2xl shadow-md flex justify-between items-center relative overflow-hidden mb-6">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold flex items-center"><i class="fas fa-warehouse mr-3"></i> Stok Gudang</h2>
            <p class="text-purple-100 text-sm mt-1">Sistem Manajemen Inventaris & Stok Kain</p>
        </div>
        <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
            <i class="fas fa-boxes text-9xl"></i>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form action="" method="GET" class="d-flex shadow-sm rounded-lg overflow-hidden border bg-white">
            <input type="hidden" name="page" value="gudang">
            <input type="text" name="search" class="form-control border-0" placeholder="Cari Kode, Nama, Supplier..."
                value="<?= htmlspecialchars($search) ?>" style="min-width: 250px;">
            <button type="submit" class="btn btn-light border-start"><i class="fas fa-search text-muted"></i></button>
        </form>

        <div class="d-flex gap-2">
            <button class="btn btn-outline-purple" data-bs-toggle="modal" data-bs-target="#restockModal">
                <i class="fas fa-boxes me-2"></i> Restock Lama
            </button>
            <button class="btn btn-purple" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="fas fa-plus me-2"></i> Kain Baru
            </button>
        </div>
    </div>

    <div class="card card-clean mb-4">
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 25%;">Nama Kain</th>
                        <th style="width: 20%;">Supplier</th>
                        <th style="width: 15%;">Stok Gudang</th>
                        <th style="width: 15%;">Stok Toko</th>
                        <th style="width: 15%;">Harga Beli</th>
                        <th style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data produk. Silahkan tambah baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $item):
                            $isLow = $item['stock_gudang'] < 50;
                            $stockClass = $isLow ? 'text-stock-low' : '';
                            ?>
                            <tr>
                                <td class="text-secondary font-monospace"><?= htmlspecialchars($item['code']) ?></td>
                                <td class="text-dark"><?= htmlspecialchars($item['name']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($item['supplier_name'] ?? '-') ?></td>
                                <td class="<?= $stockClass ?>">
                                    <?= number_format($item['stock_gudang']) ?>         <?= $item['unit'] ?>
                                </td>
                                <td>
                                    <span class="badge-toko px-2 py-1 rounded">
                                        <?= number_format($item['stock_toko']) ?>         <?= $item['unit'] ?>
                                    </span>
                                </td>
                                <td class="text-muted">Rp <?= number_format($item['price_buy'], 0, ',', '.') ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-light text-success"
                                            onclick="fillTransferModal(<?= htmlspecialchars(json_encode($item)) ?>)"
                                            data-bs-toggle="modal" data-bs-target="#transferModal" title="Kirim ke Toko">
                                            <i class="fas fa-truck"></i>
                                        </button>

                                        <button class="btn btn-sm btn-light text-primary"
                                            onclick="fillEditModal(<?= htmlspecialchars(json_encode($item)) ?>)"
                                            data-bs-toggle="modal" data-bs-target="#editProductModal" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form action="modules/gudang/process.php" method="POST"
                                            onsubmit="return confirm('APAKAH ANDA YAKIN? \nData yang dihapus tidak dapat dikembalikan!');">
                                            <input type="hidden" name="action" value="delete_product">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-light text-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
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

<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-purple-700">Registrasi Kain Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="modules/gudang/process.php" method="POST">
                    <input type="hidden" name="action" value="add_product">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Kode Kain (SKU)</label>
                            <input type="text" class="form-control bg-light" name="code"
                                placeholder="e.g K-<?= rand(100, 999) ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">Nama Kain</label>
                            <input type="text" class="form-control bg-light" name="name"
                                placeholder="Contoh: Cotton Combed 30s Hitam" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Supplier Utama</label>
                            <select class="form-select bg-light" name="supplier_id" required>
                                <option value="">-- Pilih Supplier --</option>
                                <?php
                                $stmtS = $pdo->query("SELECT * FROM suppliers ORDER BY name ASC");
                                $suppliers = $stmtS->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($suppliers as $s) {
                                    echo "<option value='{$s['id']}'>{$s['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Satuan</label>
                            <select class="form-select bg-light" name="unit">
                                <option value="Roll">Roll</option>
                                <option value="Meter">Meter</option>
                                <option value="Kg">Kg</option>
                                <option value="Yard">Yard</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Kategori</label>
                            <input type="text" class="form-control bg-light" name="category" placeholder="e.g Cotton">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Harga Beli (Modal)</label>
                            <input type="number" class="form-control bg-light" name="price_buy" placeholder="0"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Harga Jual (Toko)</label>
                            <input type="number" class="form-control bg-light" name="price_sell" placeholder="0"
                                required>
                        </div>

                        <div class="col-12">
                            <hr class="my-2">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Stok Awal (Gudang)</label>
                            <input type="number" class="form-control bg-light border-2 border-purple-100"
                                name="initial_stock" placeholder="0">
                            <small class="text-muted text-xs">Akan langsung masuk stok gudang.</small>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-purple">Simpan Produk Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="restockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Restock Barang Lama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="modules/gudang/process.php" method="POST">
                    <input type="hidden" name="action" value="inbound">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Pilih Kain</label>
                        <select class="form-select bg-light border-0" name="product_id" required>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['code'] ?> - <?= $p['name'] ?> (Stok:
                                    <?= $p['stock_gudang'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Jumlah Masuk</label>
                        <input type="number" step="0.01" class="form-control bg-light border-0" name="qty"
                            placeholder="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Catatan (Optional)</label>
                        <input type="text" class="form-control bg-light border-0" name="note"
                            placeholder="Contoh: Sisa PO-001">
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-purple">Simpan Stok Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-primary">Edit data Kain</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="modules/gudang/process.php" method="POST">
                    <input type="hidden" name="action" value="edit_product">
                    <input type="hidden" name="id" id="edit-id">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Kode Kain (SKU)</label>
                            <input type="text" class="form-control bg-light" name="code" id="edit-code" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">Nama Kain</label>
                            <input type="text" class="form-control bg-light" name="name" id="edit-name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Supplier Utama</label>
                            <select class="form-select bg-light" name="supplier_id" id="edit-supplier" required>
                                <option value="">-- Pilih Supplier --</option>
                                <?php foreach ($suppliers as $s): ?>
                                    <option value='<?= $s['id'] ?>'><?= $s['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Satuan</label>
                            <select class="form-select bg-light" name="unit" id="edit-unit">
                                <option value="Roll">Roll</option>
                                <option value="Meter">Meter</option>
                                <option value="Kg">Kg</option>
                                <option value="Yard">Yard</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Kategori</label>
                            <input type="text" class="form-control bg-light" name="category" id="edit-category">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Harga Beli (Modal)</label>
                            <input type="number" class="form-control bg-light" name="price_buy" id="edit-price-buy"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Harga Jual (Toko)</label>
                            <input type="number" class="form-control bg-light" name="price_sell" id="edit-price-sell"
                                required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="transferModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-success">Kirim Stok ke Toko</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="modules/gudang/process.php" method="POST">
                    <input type="hidden" name="action" value="transfer">
                    <input type="hidden" name="product_id" id="transfer-id">

                    <div class="alert alert-info py-2" style="font-size: 0.9rem;">
                        <i class="fas fa-info-circle me-1"></i> Stok Gudang saat ini: <span id="transfer-current-stock"
                            class="fw-bold">0</span> <span id="transfer-unit"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Produk</label>
                        <input type="text" class="form-control bg-light" id="transfer-name" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Jumlah Kirim</label>
                        <input type="number" step="0.01" class="form-control bg-light border-success" name="qty"
                            placeholder="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Catatan</label>
                        <input type="text" class="form-control bg-light" name="note"
                            placeholder="Contoh: Permintaan Toko A">
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success">Kirim ke Toko</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            document.body.appendChild(modal);
        });
    });

    /**
     * Populate edit modal with product data
     */
    function fillEditModal(data) {
        document.getElementById('edit-id').value = data.id;
        document.getElementById('edit-code').value = data.code;
        document.getElementById('edit-name').value = data.name;
        document.getElementById('edit-supplier').value = data.supplier_id;
        document.getElementById('edit-unit').value = data.unit;
        document.getElementById('edit-category').value = data.category;
        document.getElementById('edit-price-buy').value = data.price_buy;
        document.getElementById('edit-price-sell').value = data.price_sell;
    }

    /**
     * Populate transfer modal with product data
     */
    function fillTransferModal(data) {
        document.getElementById('transfer-id').value = data.id;
        document.getElementById('transfer-name').value = data.code + ' - ' + data.name;
        document.getElementById('transfer-current-stock').innerText = data.stock_gudang;
        document.getElementById('transfer-unit').innerText = data.unit;
    }
</script>