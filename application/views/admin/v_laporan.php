<style>
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }
    
    .chart-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .filter-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .table-responsive {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Laporan Penjualan</h2>
        <div>
            <a href="<?php echo site_url('admin/print_laporan?' . http_build_query(['date_from' => $date_from, 'date_to' => $date_to, 'status' => $status])); ?>" 
               target="_blank" class="btn btn-secondary">
                <i class="fas fa-print"></i> Print
            </a>
            <a href="<?php echo site_url('admin/export_laporan?' . http_build_query(['date_from' => $date_from, 'date_to' => $date_to, 'status' => $status])); ?>" 
               class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="filter-card">
        <form method="GET" action="<?php echo site_url('admin/laporan'); ?>" class="row align-items-end">
            <div class="col-md-3">
                <label><strong>Tanggal Mulai</strong></label>
                <input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>" required>
            </div>
            <div class="col-md-3">
                <label><strong>Tanggal Selesai</strong></label>
                <input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>" required>
            </div>
            <div class="col-md-3">
                <label><strong>Status</strong></label>
                <select name="status" class="form-control">
                    <option value="all" <?php echo ($status == 'all') ? 'selected' : ''; ?>>Semua Status</option>
                    <option value="Selesai" <?php echo ($status == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                    <option value="Diproses" <?php echo ($status == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Menunggu Konfirmasi" <?php echo ($status == 'Menunggu Konfirmasi') ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="Dibatalkan" <?php echo ($status == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Statistics -->
    <div class="row">
        <div class="col-md-4">
            <div class="stat-card border-left-primary">
                <div class="stat-icon bg-primary text-white">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h6 class="text-muted">Total Pendapatan</h6>
                <h3 class="text-primary font-weight-bold">
                    Rp <?php echo number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.'); ?>
                </h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-left-success">
                <div class="stat-icon bg-success text-white">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h6 class="text-muted">Total Transaksi</h6>
                <h3 class="text-success font-weight-bold">
                    <?php echo number_format($summary['total_transaksi'] ?? 0); ?>
                </h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card border-left-info">
                <div class="stat-icon bg-info text-white">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h6 class="text-muted">Rata-rata Transaksi</h6>
                <h3 class="text-info font-weight-bold">
                    Rp <?php echo number_format($summary['rata_rata_transaksi'] ?? 0, 0, ',', '.'); ?>
                </h3>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Grafik Penjualan Harian -->
        <div class="col-md-8">
            <div class="chart-container">
                <h5 class="mb-3"><i class="fas fa-chart-area text-primary"></i> Grafik Penjualan Harian</h5>
                <canvas id="dailySalesChart" height="80"></canvas>
            </div>
        </div>

        <!-- Top Menu -->
        <div class="col-md-4">
            <div class="chart-container">
                <h5 class="mb-3"><i class="fas fa-star text-warning"></i> Menu Terlaris</h5>
                <div class="list-group list-group-flush">
                    <?php if (!empty($top_menu)): ?>
                        <?php foreach ($top_menu as $index => $menu): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo ($index + 1) . '. ' . $menu['NamaMenu']; ?></strong>
                                    <br><small class="text-muted"><?php echo $menu['Kategori']; ?></small>
                                </div>
                                <span class="badge badge-primary badge-pill"><?php echo $menu['total_terjual']; ?> item</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">Tidak ada data</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue by Category & Payment Method -->
    <div class="row">
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="mb-3"><i class="fas fa-tags text-success"></i> Pendapatan per Kategori</h5>
                <canvas id="categoryChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="mb-3"><i class="fas fa-credit-card text-info"></i> Metode Pembayaran</h5>
                <canvas id="paymentChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Detail Transactions Table -->
    <div class="table-responsive">
        <h5 class="mb-3"><i class="fas fa-receipt text-primary"></i> Detail Transaksi</h5>
        <table class="table table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID Order</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>No Meja</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sales_data)): ?>
                    <?php foreach ($sales_data as $sale): ?>
                        <tr>
                            <td><strong>#<?php echo $sale['IdOrder']; ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($sale['TanggalOrder'])); ?></td>
                            <td><?php echo $sale['NamaPelanggan'] ?? '-'; ?></td>
                            <td><span class="badge badge-secondary"><?php echo $sale['NomorMeja'] ?? '-'; ?></span></td>
                            <td><strong>Rp <?php echo number_format($sale['TotalHarga'], 0, ',', '.'); ?></strong></td>
                            <td>
                                <?php 
                                $badge = [
                                    'Selesai' => 'success',
                                    'Diproses' => 'warning',
                                    'Menunggu Konfirmasi' => 'info',
                                    'Dibatalkan' => 'danger'
                                ];
                                ?>
                                <span class="badge badge-<?php echo $badge[$sale['Status']] ?? 'secondary'; ?>">
                                    <?php echo $sale['Status']; ?>
                                </span>
                            </td>
                            <td><?php echo $sale['MetodePembayaran'] ?? '-'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data transaksi</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Daily Sales Chart
const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($daily_chart, 'tanggal')); ?>,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: <?php echo json_encode(array_column($daily_chart, 'total_pendapatan')); ?>,
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Category Revenue Chart
const catCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(catCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($category_revenue, 'Kategori')); ?>,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: <?php echo json_encode(array_column($category_revenue, 'total_pendapatan')); ?>,
            backgroundColor: ['#28a745', '#ffc107', '#17a2b8', '#6f42c1', '#e83e8c']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});

// Payment Method Chart
const payCtx = document.getElementById('paymentChart').getContext('2d');
new Chart(payCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($payment_stats, 'MetodePembayaran')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($payment_stats, 'total_nilai')); ?>,
            backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

</body>
</html>