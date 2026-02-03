<?php
if (!isset($pdo)) {
    $configPath = __DIR__ . '/../../config/database.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    }
}

$totalStock = 0;
$pendingPO = 0;
$revenueToday = 0;
$chartLabels = [];
$chartDataSales = [];

$today = date('Y-m-d');

/**
 * Format date to Indonesian string
 */
function indonesian_date($date)
{
    $months = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $days = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    $timestamp = strtotime($date);
    $dayName = $days[date('l', $timestamp)];
    $day = date('d', $timestamp);
    $month = $months[(int) date('m', $timestamp)];
    $year = date('Y', $timestamp);

    return "$dayName, $day $month $year";
}
$currentDateIndo = indonesian_date($today);

if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT SUM(stock_gudang + stock_toko) FROM products");
        $totalStock = $stmt->fetchColumn() ?: 0;

        $stmt = $pdo->query("SELECT COUNT(*) FROM purchases WHERE status = 'pending'");
        $pendingPO = $stmt->fetchColumn() ?: 0;

        $stmt = $pdo->query("SELECT COUNT(*) FROM purchases");
        $totalPOCount = $stmt->fetchColumn() ?: 0;

        $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM sales WHERE DATE(sale_date) = ?");
        $stmt->execute([$today]);
        $revenueToday = $stmt->fetchColumn() ?: 0;

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $days[] = date('Y-m-d', strtotime("-$i days"));
        }

        $placeholders = implode(',', array_fill(0, count($days), '?'));
        $stmtSales = $pdo->prepare("SELECT DATE(sale_date) as d, SUM(total_amount) as total FROM sales WHERE DATE(sale_date) IN ($placeholders) GROUP BY DATE(sale_date)");
        $stmtSales->execute($days);
        $salesMap = $stmtSales->fetchAll(PDO::FETCH_KEY_PAIR);

        foreach ($days as $d) {
            $chartLabels[] = date('d M', strtotime($d));
            $chartDataSales[] = $salesMap[$d] ?? 0;
        }

        $topProductsLabels = [];
        $topProductsData = [];
        if ($_SESSION['role'] === 'purchasing') {
            $stmtTop = $pdo->query("SELECT p.name, SUM(si.quantity) as total_qty 
                                    FROM sale_items si 
                                    JOIN products p ON si.product_id = p.id 
                                    GROUP BY p.id 
                                    ORDER BY total_qty DESC 
                                    LIMIT 5");
            $topProducts = $stmtTop->fetchAll(PDO::FETCH_ASSOC);
            foreach ($topProducts as $prod) {
                $topProductsLabels[] = $prod['name'];
                $topProductsData[] = $prod['total_qty'];
            }
        }

    } catch (PDOException $e) {
    }
}
?>

<div class="container mx-auto px-4 py-8">
    <div
        class="bg-gradient-to-r from-gray-800 to-gray-600 text-white p-6 rounded-2xl shadow-md flex justify-between items-center relative overflow-hidden mb-8">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold flex items-center">
                <i class="fas fa-tachometer-alt mr-3"></i>
                <?= $_SESSION['role'] === 'purchasing' ? 'Purchasing Dashboard' : 'Executive Dashboard' ?>
            </h2>
            <p class="text-gray-200 text-sm mt-1">
                <?= $_SESSION['role'] === 'purchasing' ? 'Kelola pembelian dan stok gudang' : 'Ringkasan Performa & Statistik Utama' ?>
            </p>
        </div>

        <div class="relative z-10 text-right hidden md:block">
            <div class="bg-white/10 backdrop-blur-md px-4 py-2 rounded-xl border border-white/20 shadow-sm">
                <p class="text-xs text-blue-200 font-medium uppercase tracking-wider mb-1">Hari Ini</p>
                <p class="text-xl font-bold tracking-tight text-white" id="realtimeClock"><?= $currentDateIndo ?></p>
            </div>
        </div>

        <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4">
            <i class="fas fa-chart-line text-9xl"></i>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-shadow">
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Stok Kain</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2"><?= number_format($totalStock) ?> Roll</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500 hover:shadow-md transition-shadow">
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">PO Pending</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2"><?= number_format($pendingPO) ?></p>
        </div>

        <?php if ($_SESSION['role'] !== 'purchasing'): ?>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 hover:shadow-md transition-shadow">
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Omset Hari Ini</h3>
                <p class="text-3xl font-bold text-gray-800 mt-2">Rp <?= number_format($revenueToday, 0, ',', '.') ?></p>
            </div>
        <?php else: ?>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-indigo-500 hover:shadow-md transition-shadow">
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total PO Dibuat</h3>
                <p class="text-3xl font-bold text-gray-800 mt-2"><?= number_format($totalPOCount) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($_SESSION['role'] !== 'purchasing'): ?>
        <div class="mt-8 bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold text-lg mb-4 text-gray-800">Tren Penjualan</h3>
            <div class="h-64 rounded flex items-center justify-center relative w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    <?php else: ?>
        <div class="mt-8 bg-white p-6 rounded-xl shadow-sm">
            <h3 class="font-bold text-lg mb-4 text-gray-800">Kain Terlaris (Top 5)</h3>
            <div class="h-64 rounded flex items-center justify-center relative w-full">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const role = "<?= $_SESSION['role'] ?? '' ?>";

        if (role !== 'purchasing') {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const labels = <?= json_encode($chartLabels) ?>;
            const data = <?= json_encode($chartDataSales) ?>;

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Penjualan',
                        data: data,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#2563eb',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    let label = context.dataset.label || '';
                                    if (label) label += ': ';
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
                                    if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                                    return value;
                                }
                            }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        } else {
            const ctxTop = document.getElementById('topProductsChart').getContext('2d');
            const labelsTop = <?= json_encode($topProductsLabels ?? []) ?>;
            const dataTop = <?= json_encode($topProductsData ?? []) ?>;

            new Chart(ctxTop, {
                type: 'bar',
                data: {
                    labels: labelsTop,
                    datasets: [{
                        label: 'Terjual (Unit)',
                        data: dataTop,
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(139, 92, 246, 0.8)'
                        ],
                        borderRadius: 5,
                        borderWidth: 0
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.parsed.x + ' Unit';
                                }
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true },
                        y: { grid: { display: false } }
                    }
                }
            });
        }
    });

    /**
     * Update the dashboard clock
     */
    function updateDashboardClock() {
        const clockElement = document.getElementById('realtimeClock');
        if (clockElement) {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const formattedTime = now.toLocaleString('id-ID', options);
            clockElement.textContent = formattedTime;
        }
    }

    setInterval(updateDashboardClock, 1000);
    updateDashboardClock();
</script>