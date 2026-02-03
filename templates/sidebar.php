<aside class="sidebar">
    <div class="sidebar-header">
        <h2 class="logo"><i class="fas fa-layer-group me-2"></i> Karunia Textile</h2>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="index.php?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt" style="width: 20px; margin-right: 10px;"></i> Dashboard
                </a>
            </li>
            <li class="nav-divider">Menu Utama</li>
            <li>
                <a href="index.php?page=gudang" class="nav-link <?= $page == 'gudang' ? 'active' : '' ?>">
                    <i class="fas fa-warehouse" style="width: 20px; margin-right: 10px;"></i> Gudang
                </a>
            </li>
            <?php if ($_SESSION['role'] !== 'purchasing'): ?>
                <li>
                    <a href="#" class="nav-link" style="cursor: default; opacity: 1; background: rgba(255,255,255,0.02)">
                        <i class="fas fa-store" style="width: 20px; margin-right: 10px;"></i> Toko
                    </a>
                </li>
                <li>
                    <a href="index.php?page=toko" class="nav-link <?= $page == 'toko' ? 'active' : '' ?>"
                        style="padding-left: 3rem; font-size: 0.9rem;">
                        <i class="fas fa-cash-register" style="width: 18px; margin-right: 8px;"></i> Kasir
                    </a>
                </li>
                <li>
                    <a href="index.php?page=toko_stok" class="nav-link <?= $page == 'toko_stok' ? 'active' : '' ?>"
                        style="padding-left: 3rem; font-size: 0.9rem;">
                        <i class="fas fa-box-open" style="width: 18px; margin-right: 8px;"></i> Stok
                    </a>
                </li>
            <?php endif; ?>
            <li>
                <a href="index.php?page=purchasing" class="nav-link <?= $page == 'purchasing' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart" style="width: 20px; margin-right: 10px;"></i> Purchasing
                </a>
            </li>
            <?php if ($_SESSION['role'] !== 'purchasing'): ?>
                <li>
                    <a href="index.php?page=finance" class="nav-link <?= $page == 'finance' ? 'active' : '' ?>">
                        <i class="fas fa-money-bill-wave" style="width: 20px; margin-right: 10px;"></i> Finance
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>