<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan - Cakyu Order</title>
    <style>
        @media print {
            .no-print { display: none; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            color: #FF5733;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 20px 0;
        }
        
        .summary-card {
            border: 2px solid #ddd;
            padding: 15px;
            text-align: center;
        }
        
        .summary-card h3 {
            margin: 0;
            color: #007bff;
            font-size: 24px;
        }
        
        .summary-card p {
            margin: 5px 0 0 0;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        th {
            background: #007bff;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .footer {
            margin-top: 50px;
            text-align: right;
            font-style: italic;
            color: #666;
        }
        
        .section-title {
            background: #343a40;
            color: white;
            padding: 10px;
            margin: 30px 0 10px 0;
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 5px;">
            Print Laporan
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; cursor: pointer; border-radius: 5px;">
            Tutup
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>CAKYU ORDER</h1>
        <h2>Laporan Penjualan</h2>
        <p>Periode: <?php echo date('d/m/Y', strtotime($date_from)); ?> - <?php echo date('d/m/Y', strtotime($date_to)); ?></p>
        <p>Status: <strong><?php echo ($status == 'all') ? 'Semua' : $status; ?></strong></p>
    </div>

    <!-- Summary -->
    <div class="summary-grid">
        <div class="summary-card">
            <h3>Rp <?php echo number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.'); ?></h3>
            <p>Total Pendapatan</p>
        </div>
        <div class="summary-card">
            <h3><?php echo number_format($summary['total_transaksi'] ?? 0); ?></h3>
            <p>Total Transaksi</p>
        </div>
        <div class="summary-card">
            <h3>Rp <?php echo number_format($summary['rata_rata_transaksi'] ?? 0, 0, ',', '.'); ?></h3>
            <p>Rata-rata per Transaksi</p>
        </div>
    </div>

    <!-- Top Selling Menu -->
    <div class="section-title">⭐ Menu Terlaris</div>
    <table>
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th width="120">Total Terjual</th>
                <th width="150">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($top_menu)): ?>
                <?php foreach ($top_menu as $index => $menu): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><strong><?php echo $menu['NamaMenu']; ?></strong></td>
                        <td><?php echo $menu['Kategori']; ?></td>
                        <td><?php echo $menu['total_terjual']; ?> item</td>
                        <td>Rp <?php echo number_format($menu['total_pendapatan'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center;">Tidak ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Category Revenue -->
    <div class="section-title">📊 Pendapatan per Kategori</div>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th width="120">Jumlah Transaksi</th>
                <th width="120">Total Item</th>
                <th width="150">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($category_revenue)): ?>
                <?php foreach ($category_revenue as $cat): ?>
                    <tr>
                        <td><strong><?php echo $cat['Kategori']; ?></strong></td>
                        <td><?php echo $cat['jumlah_transaksi']; ?></td>
                        <td><?php echo $cat['total_item']; ?></td>
                        <td>Rp <?php echo number_format($cat['total_pendapatan'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align: center;">Tidak ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Transaction Details -->
    <div class="section-title">🧾 Detail Transaksi</div>
    <table>
        <thead>
            <tr>
                <th width="80">ID Order</th>
                <th width="140">Tanggal</th>
                <th>Pelanggan</th>
                <th width="80">Meja</th>
                <th width="130">Total</th>
                <th width="120">Status</th>
                <th width="100">Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sales_data)): ?>
                <?php foreach ($sales_data as $sale): ?>
                    <tr>
                        <td><strong>#<?php echo $sale['IdOrder']; ?></strong></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($sale['TanggalOrder'])); ?></td>
                        <td><?php echo $sale['NamaPelanggan'] ?? '-'; ?></td>
                        <td><?php echo $sale['NomorMeja'] ?? '-'; ?></td>
                        <td><strong>Rp <?php echo number_format($sale['TotalHarga'], 0, ',', '.'); ?></strong></td>
                        <td><?php echo $sale['Status']; ?></td>
                        <td><?php echo $sale['MetodePembayaran'] ?? '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align: center;">Tidak ada data transaksi</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Dicetak pada: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Dicetak oleh: <?php echo $this->session->userdata('Username'); ?></p>
    </div>
</body>
</html>