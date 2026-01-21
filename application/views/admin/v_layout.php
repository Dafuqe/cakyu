<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Cakyu Order</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        :root {
            --cakyu-orange: #FF5733;
            --sidebar-bg: #2C3E50;
            --sidebar-hover: #34495E;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ECF0F1;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #1a252f 100%);
            color: white;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 25px 20px;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h3 {
            color: var(--cakyu-orange);
            font-weight: bold;
            margin: 0;
            font-size: 1.5rem;
        }
        
        .sidebar-header small {
            color: #BDC3C7;
            font-size: 0.85rem;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            display: block;
            padding: 15px 25px;
            color: #ECF0F1;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            position: relative;
        }
        
        .menu-item:hover {
            background-color: var(--sidebar-hover);
            border-left-color: var(--cakyu-orange);
            color: white;
            text-decoration: none;
            padding-left: 30px;
        }
        
        .menu-item.active {
            background-color: var(--sidebar-hover);
            border-left-color: var(--cakyu-orange);
            color: white;
        }
        
        .menu-item i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .menu-section {
            padding: 15px 25px 10px;
            color: #95A5A6;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 20px 30px;
            margin: -30px -30px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h4 {
            margin: 0;
            color: #2C3E50;
            font-weight: bold;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--cakyu-orange) 0%, #ff7961 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .btn-logout {
            background-color: #E74C3C;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background-color: #C0392B;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(231,76,60,0.3);
        }
        
        /* Badge untuk notifikasi */
        .menu-badge {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--cakyu-orange);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h3,
            .sidebar-header small,
            .menu-item span,
            .menu-section {
                display: none;
            }
            
            .menu-item {
                text-align: center;
                padding: 15px 10px;
            }
            
            .menu-item i {
                margin: 0;
            }
            
            .main-content {
                margin-left: 70px;
            }
        }
        
        /* Alert Styles */
        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-utensils"></i> Cakyu</h3>
            <small>Admin Panel</small>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">Main Menu</div>
            
            <a href="<?php echo site_url('admin/dashboard'); ?>" class="menu-item <?php echo ($this->uri->segment(2) == 'dashboard' || $this->uri->segment(2) == '') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="<?php echo site_url('admin/orders'); ?>" class="menu-item <?php echo ($this->uri->segment(2) == 'orders') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Pesanan</span>
                <?php if (isset($jumlah_pesanan_baru) && $jumlah_pesanan_baru > 0): ?>
                    <span class="menu-badge"><?php echo $jumlah_pesanan_baru; ?></span>
                <?php endif; ?>
            </a>
            
            <div class="menu-section">Menu Management</div>
            
            <a href="<?php echo site_url('menuadmin'); ?>" class="menu-item <?php echo ($this->uri->segment(1) == 'menuadmin') ? 'active' : ''; ?>">
                <i class="fas fa-hamburger"></i>
                <span>Kelola Menu</span>
            </a>
            
            <div class="menu-section">QR & Meja</div>
            
            <a href="<?php echo site_url('admin/qr_generator'); ?>" class="menu-item <?php echo ($this->uri->segment(2) == 'qr_generator') ? 'active' : ''; ?>">
                <i class="fas fa-qrcode"></i>
                <span>QR Code Generator</span>
            </a>
            
            <a href="<?php echo site_url('admin/manage_meja'); ?>" class="menu-item <?php echo ($this->uri->segment(2) == 'manage_meja') ? 'active' : ''; ?>">
                <i class="fas fa-chair"></i>
                <span>Kelola Meja</span>
            </a>

            <div class="menu-section">Laporan</div>

            <a href="<?php echo site_url('admin/laporan'); ?>" class="menu-item <?php echo ($this->uri->segment(2) == 'laporan') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan Penjualan</span>
            </a>
            
            <div class="menu-section">Pengaturan</div>
            
            <a href="<?php echo site_url('admin/payment_settings'); ?>" class="menu-item <?php echo ($this->uri->segment(2) == 'payment_settings') ? 'active' : ''; ?>">
                <i class="fas fa-mobile-alt"></i>
                <span>Pengaturan QRIS</span>
            </a>
            
            <a href="<?php echo site_url('admin/logout'); ?>" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h4>
                <?php 
                $segment = $this->uri->segment(2);
                $titles = [
                    'dashboard' => 'Dashboard',
                    'orders' => 'Kelola Pesanan',
                    'qr_generator' => 'QR Code Generator',
                    'manage_meja' => 'Kelola Meja',
                    'laporan' => 'Laporan Penjualan',
                    'payment_settings' => 'Pengaturan QRIS',
                ];
                
                if ($this->uri->segment(1) == 'menuadmin') {
                    echo 'Kelola Menu';
                } else {
                    echo $titles[$segment] ?? 'Admin Panel';
                }
                ?>
            </h4>
            
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($this->session->userdata('Username'), 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo $this->session->userdata('Username'); ?></strong><br>
                    <small class="text-muted"><?php echo ucfirst($this->session->userdata('Role')); ?></small>
                </div>
                <a href="<?php echo site_url('admin/logout'); ?>" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        
        <!-- Content will be loaded here -->