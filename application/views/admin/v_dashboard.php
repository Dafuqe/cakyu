<style>
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .recent-order-row {
        border-left: 3px solid transparent;
        transition: all 0.3s;
    }
    
    .recent-order-row:hover {
        border-left-color: #FF5733;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .order-time {
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .stat-card {
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important;
    }
</style>

<div class="container-fluid">
    <h2 class="mb-4">Dashboard Administrator</h2>
    
    <div class="row">
        <!-- Card Pesanan Baru -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-left-warning h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pesanan Baru
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo $jumlah_pesanan_baru; ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="<?php echo site_url('admin/orders'); ?>" class="small text-warning font-weight-bold">
                        Lihat Detail Pesanan &rarr;
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Card Menu Tersedia -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-left-success h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Menu Tersedia
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo $jumlah_menu_tersedia; ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-utensils fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="<?php echo site_url('menuadmin'); ?>" class="small text-success font-weight-bold">
                        Kelola Menu &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Card Total Pesanan Hari Ini -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-left-info h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Pesanan Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $today_orders = $this->db->where('DATE(TanggalOrder)', date('Y-m-d'))->from('orders')->count_all_results();
                                echo $today_orders;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="<?php echo site_url('admin/orders'); ?>" class="small text-info font-weight-bold">
                        Lihat Semua &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Card Pendapatan Hari Ini -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-left-primary h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Pendapatan Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $this->db->select_sum('TotalHarga');
                                $this->db->where('DATE(TanggalOrder)', date('Y-m-d'));
                                $this->db->where('Status', 'Selesai');
                                $revenue = $this->db->get('orders')->row()->TotalHarga;
                                echo 'Rp ' . number_format($revenue ?? 0, 0, ',', '.');
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="<?php echo site_url('admin/laporan'); ?>" class="small text-primary font-weight-bold">
                        Lihat Laporan &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Aktivitas Pesanan Terbaru -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-clock"></i> Aktivitas Pesanan Terbaru
            </h6>
            <a href="<?php echo site_url('admin/orders'); ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-list"></i> Lihat Semua
            </a>
        </div>
        <div class="card-body">
            <?php if (!empty($recent_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="100">ID Order</th>
                                <th>Pelanggan</th>
                                <th width="80">Meja</th>
                                <th>Waktu</th>
                                <th width="130">Total</th>
                                <th width="120">Pembayaran</th>
                                <th width="150">Status</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr class="recent-order-row">
                                    <td>
                                        <strong class="text-primary">#<?php echo $order['IdOrder']; ?></strong>
                                    </td>
                                    <td>
                                        <i class="fas fa-user-circle text-muted"></i> 
                                        <strong><?php echo $order['NamaPelanggan'] ?? '-'; ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-chair"></i> <?php echo $order['NomorMeja'] ?? '-'; ?>
                                        </span>
                                    </td>
                                    <td class="order-time">
                                        <i class="far fa-clock"></i>
                                        <?php 
                                        $time = strtotime($order['TanggalOrder']);
                                        $diff = time() - $time;
                                        if ($diff < 3600) {
                                            echo floor($diff / 60) . ' menit lalu';
                                        } elseif ($diff < 86400) {
                                            echo floor($diff / 3600) . ' jam lalu';
                                        } else {
                                            echo date('d/m/Y H:i', $time);
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            Rp <?php echo number_format($order['TotalHarga'], 0, ',', '.'); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?php if ($order['MetodePembayaran'] == 'QRIS'): ?>
                                            <span class="badge badge-info">
                                                <i class=""></i> QRIS
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">
                                                <i class=""></i> COD
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $status_colors = [
                                            'Menunggu Konfirmasi' => 'warning',
                                            'Diproses' => 'info',
                                            'Selesai' => 'success',
                                            'Dibatalkan' => 'danger'
                                        ];
                                        $color = $status_colors[$order['Status']] ?? 'secondary';
                                        ?>
                                        <span class="status-badge badge badge-<?php echo $color; ?>">
                                            <?php echo $order['Status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo site_url('admin/orders'); ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada pesanan terbaru</p>
                    <a href="<?php echo site_url('admin/orders'); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Lihat Semua Pesanan
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($recent_orders)): ?>
        <div class="card-footer bg-light">
            <div class="row">
                <div class="col-md-4 text-center">
                    <small class="text-muted">Total Transaksi Hari Ini</small>
                    <h5 class="mb-0 text-info">
                        <?php 
                        $today = $this->db->where('DATE(TanggalOrder)', date('Y-m-d'))->from('orders')->count_all_results();
                        echo $today;
                        ?>
                    </h5>
                </div>
                <div class="col-md-4 text-center border-left">
                    <small class="text-muted">Menunggu Konfirmasi</small>
                    <h5 class="mb-0 text-warning">
                        <?php echo $jumlah_pesanan_baru; ?>
                    </h5>
                </div>
                <div class="col-md-4 text-center border-left">
                    <small class="text-muted">Selesai Hari Ini</small>
                    <h5 class="mb-0 text-success">
                        <?php 
                        $done = $this->db->where('DATE(TanggalOrder)', date('Y-m-d'))
                                         ->where('Status', 'Selesai')
                                         ->from('orders')->count_all_results();
                        echo $done;
                        ?>
                    </h5>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

</div></div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
// Auto refresh setiap 30 detik untuk update data real-time
setTimeout(function() {
    location.reload();
}, 30000);
</script>

</body>
</html>x