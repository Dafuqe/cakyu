<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <title>Cakyu Order - Menu</title>
    <meta name="theme-color" content="#FF5733">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="format-detection" content="telephone=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <style>
        :root {
            --cakyu-orange: #FF5733;
            --cakyu-gray: #E0E0E0;
        }
        .header-top {
            background-color: white;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .meja-tag {
            background-color: #388E3C;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .nav-pills .nav-link {
            border-radius: 5px;
            color: black;
            background-color: var(--cakyu-gray);
            margin-right: 10px;
            padding: 8px 18px;
            font-weight: 500;
        }
        .nav-pills .nav-link.active {
            color: white;
            background-color: var(--cakyu-orange);
        }
        .menu-category-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-top: 20px;
            margin-bottom: 15px;
            border-left: 5px solid var(--cakyu-orange);
            padding-left: 10px;
        }
        .menu-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.2s;
            height: 100%;
        }
        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .menu-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-body-menu {
            padding: 10px 15px;
        }
        .menu-price {
            font-size: 1.25rem;
            font-weight: bold;
            color: #333;
        }
        .btn-tambah {
            background-color: var(--cakyu-orange);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            cursor: pointer;
        }
        
        /* Cart Modal Styles */
        .cart-modal {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.2);
            transform: translateY(100%);
            transition: transform 0.3s ease-in-out;
            z-index: 9999;
            max-height: 80vh;
            overflow-y: auto;
        }
        .cart-modal.show {
            transform: translateY(0);
        }
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 9998;
            display: none;
        }
        .cart-overlay.show {
            display: block;
        }
        .cart-header {
            background-color: var(--cakyu-orange);
            color: white;
            padding: 15px 20px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            font-size: 1.25rem;
            font-weight: bold;
        }
        .cart-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .cart-item-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .cart-item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .cart-item-price {
            color: #666;
        }
        .cart-item-quantity {
            display: flex;
            align-items: center;
            margin-left: 10px;
        }
        .qty-btn {
            background-color: var(--cakyu-orange);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .qty-display {
            margin: 0 10px;
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }
        .delete-item {
            color: #dc3545;
            cursor: pointer;
            margin-left: 10px;
            font-size: 1.2rem;
        }
        
        /* Catatan Styles */
        .cart-item-notes {
            margin-top: 10px;
        }
        .notes-input {
            width: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 8px 12px;
            font-size: 0.9rem;
            transition: border-color 0.3s;
        }
        .notes-input:focus {
            outline: none;
            border-color: var(--cakyu-orange);
        }
        .notes-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .notes-label i {
            margin-right: 5px;
            color: var(--cakyu-orange);
        }
        .has-notes {
            background-color: #fff8f5;
            border-left: 3px solid var(--cakyu-orange);
        }
        .notes-display {
            font-size: 0.85rem;
            color: #666;
            font-style: italic;
            margin-top: 5px;
            padding: 5px 10px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        
        .cart-footer {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1.25rem;
            font-weight: bold;
        }
        .btn-bayar {
            background-color: var(--cakyu-orange);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            font-size: 1.1rem;
        }
        .btn-lanjut {
            background-color: white;
            color: var(--cakyu-orange);
            font-weight: bold;
            border: 2px solid var(--cakyu-orange);
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            font-size: 1rem;
            margin-bottom: 10px;
        }
        .cart-empty {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        /* Riwayat Pesanan Styles */
        .riwayat-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid var(--cakyu-orange);
            cursor: pointer;
            transition: all 0.3s;
        }
        .riwayat-item:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .riwayat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .riwayat-id {
            font-weight: bold;
            color: #333;
        }
        .riwayat-status {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status-menunggu {
            background-color: #FFF3E0;
            color: #F57C00;
        }
        .status-diproses {
            background-color: #E3F2FD;
            color: #1976D2;
        }
        .status-selesai {
            background-color: #E8F5E9;
            color: #388E3C;
        }
        .status-dibatalkan {
            background-color: #FFEBEE;
            color: #D32F2F;
        }
        .riwayat-info {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        .riwayat-total {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--cakyu-orange);
            margin-top: 10px;
        }
        .empty-riwayat {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        .empty-riwayat i {
            font-size: 4rem;
            margin-bottom: 15px;
            opacity: 0.3;
        }
        
        /* Icon styles */
        .btn-outline-primary {
            border-color: var(--cakyu-orange);
            color: var(--cakyu-orange);
        }
        .btn-outline-primary:hover {
            background-color: var(--cakyu-orange);
            border-color: var(--cakyu-orange);
            color: white;
        }
        .cart-badge {
            background-color: #dc3545;  /* Merah */
            border-radius: 50%;         /* Bulat */
            width: 20px;
            height: 20px;
            display: none;              /* Tersembunyi default */
        }

        /* ========================================
           RESPONSIVE DESIGN - MEDIA QUERIES
           ======================================== */
        
        /* Mobile Small (320px - 480px) */
        @media (max-width: 480px) {
            .header-top {
                padding: 12px 15px;
            }
            
            .header-top h3 {
                font-size: 1.3rem;
            }
            
            .header-top small {
                font-size: 0.75rem;
            }
            
            .meja-tag {
                padding: 4px 10px;
                font-size: 0.85rem;
            }
            
            .btn-sm {
                padding: 4px 8px !important;
                font-size: 0.8rem !important;
            }
            
            .nav-pills .nav-link {
                padding: 6px 12px;
                font-size: 0.85rem;
                margin-right: 5px;
                margin-bottom: 5px;
            }
            
            .menu-category-title {
                font-size: 1.2rem;
                margin-top: 15px;
                margin-bottom: 10px;
            }
            
            .menu-image {
                height: 140px;
            }
            
            .menu-price {
                font-size: 1rem;
            }
            
            .btn-tambah {
                padding: 6px 10px;
                font-size: 0.85rem;
            }
            
            /* Cart Modal - Mobile */
            .cart-header {
                font-size: 1rem;
                padding: 12px 15px;
            }
            
            .cart-item {
                padding: 12px 15px;
            }
            
            .cart-item-image {
                width: 50px;
                height: 50px;
                margin-right: 10px;
            }
            
            .cart-item-name {
                font-size: 0.9rem;
            }
            
            .cart-item-price {
                font-size: 0.8rem;
            }
            
            .qty-btn {
                width: 26px;
                height: 26px;
                font-size: 0.9rem;
            }
            
            .qty-display {
                margin: 0 6px;
                font-size: 0.9rem;
            }
            
            .cart-total {
                font-size: 1rem;
            }
            
            .btn-bayar {
                padding: 10px;
                font-size: 0.95rem;
            }
            
            .btn-lanjut {
                padding: 8px;
                font-size: 0.9rem;
            }
            
            /* Floating Cart Button - Mobile */
            .cart-floating-btn {
                width: 50px !important;
                height: 50px !important;
                font-size: 1.3rem !important;
                bottom: 15px !important;
                right: 15px !important;
            }
            
            #cartBadge {
                width: 20px !important;
                height: 20px !important;
                font-size: 0.7rem !important;
            }
            
            /* Modal Info Meja - Mobile */
            .modal-meja-icon {
                font-size: 2rem !important;
            }
            
            .modal-meja-number {
                font-size: 1.8rem !important;
            }
            
            .modal-user-name {
                font-size: 1.1rem !important;
            }
        }
        
        /* Mobile Medium (481px - 767px) */
        @media (min-width: 481px) and (max-width: 767px) {
            .header-top {
                padding: 14px 18px;
            }
            
            .menu-image {
                height: 160px;
            }
            
            .nav-pills .nav-link {
                padding: 7px 15px;
                margin-right: 8px;
            }
            
            .cart-item-image {
                width: 55px;
                height: 55px;
            }
        }
        
        /* Tablet (768px - 1024px) */
        @media (min-width: 768px) and (max-width: 1024px) {
            .container {
                max-width: 720px;
            }
            
            .menu-card {
                margin-bottom: 20px;
            }
            
            .menu-image {
                height: 200px;
            }
            
            /* Cart Modal di Tablet - Center Modal */
            .cart-modal {
                left: 50%;
                right: auto;
                transform: translate(-50%, 100%);
                width: 600px;
                max-width: 90%;
            }
            
            .cart-modal.show {
                transform: translate(-50%, 0);
            }
        }
        
        /* Desktop (1025px ke atas) */
        @media (min-width: 1025px) {
            .container {
                max-width: 1140px;
            }
            
            .menu-card:hover {
                transform: translateY(-5px);
            }
            
            /* Cart Modal di Desktop - Sidebar Style */
            .cart-modal {
                left: auto;
                right: 0;
                width: 450px;
                max-width: 450px;
                border-top-left-radius: 20px;
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
                transform: translateX(100%);
                max-height: 100vh;
            }
            
            .cart-modal.show {
                transform: translateX(0);
            }
            
            .cart-header {
                border-top-right-radius: 0;
            }
        }
        
        /* Extra Wide Desktop (1440px+) */
        @media (min-width: 1440px) {
            .container {
                max-width: 1320px;
            }
            
            .menu-image {
                height: 220px;
            }
        }
        
        /* Landscape Mobile */
        @media (max-height: 500px) and (orientation: landscape) {
            .cart-modal {
                max-height: 90vh;
            }
            
            .menu-image {
                height: 120px;
            }
            
            .header-top {
                padding: 10px 15px;
            }
        }
        
        /* Print Styles */
        @media print {
            .header-top,
            .nav-pills,
            .btn-tambah,
            .cart-floating-btn,
            .cart-overlay,
            .cart-modal {
                display: none !important;
            }
            
            .menu-card {
                page-break-inside: avoid;
            }
        }
        
        /* Accessibility - Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* High Contrast Mode */
        @media (prefers-contrast: high) {
            .menu-card {
                border: 2px solid #000;
            }
            
            .btn-tambah,
            .btn-bayar {
                border: 2px solid #000;
            }
        }
        
        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #1a1a1a;
                color: #ffffff;
            }
            
            .header-top {
                background-color: #2d2d2d;
                border-bottom-color: #444;
            }
            
            .menu-card {
                background-color: #2d2d2d;
                border-color: #444;
            }
            
            .cart-modal {
                background-color: #2d2d2d;
            }
            
            .cart-item {
                border-bottom-color: #444;
            }
            
            .cart-footer {
                background-color: #1a1a1a;
            }
        }
        
        /* Touch-Friendly Improvements */
        @media (hover: none) and (pointer: coarse) {
            /* Larger touch targets for mobile */
            .btn-tambah,
            .qty-btn,
            .delete-item {
                min-height: 44px;
                min-width: 44px;
            }
            
            .nav-pills .nav-link {
                min-height: 44px;
            }
            
            .cart-floating-btn {
                min-height: 50px;
                min-width: 50px;
            }
        }
        
        /* Safe Area for Notch Devices */
        @supports (padding: max(0px)) {
            .header-top {
                padding-left: max(20px, env(safe-area-inset-left));
                padding-right: max(20px, env(safe-area-inset-right));
            }
            
            .cart-modal {
                padding-bottom: max(0px, env(safe-area-inset-bottom));
            }
        }
        
        /* Smooth Scrolling */
        @media (prefers-reduced-motion: no-preference) {
            html {
                scroll-behavior: smooth;
            }
        }
        
        /* Loading Performance */
        .menu-image {
            background-color: #f0f0f0;
            background-image: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        .menu-image[src] {
            animation: none;
            background: none;
        }
    </style>
</head>
<body>
    
    <div class="header-top d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">Cakyu Order</h3>
            <small class="text-muted" style="font-size: 0.85rem;">
                <i class="fas fa-user"></i> <?php echo html_escape($this->session->userdata('NamaPelanggan')); ?>
            </small>
        </div>
        <div class="d-flex align-items-center">
            <button class="btn btn-sm btn-outline-primary mr-2" onclick="showRiwayatPesanan()" title="Riwayat Pesanan">
                <i class="fas fa-history"></i> <span class="d-none d-md-inline">Riwayat</span>
            </button>
            <div class="meja-tag" onclick="showInfoMeja()" style="cursor: pointer;" title="Klik untuk lihat info meja & nama">
                <i class=""></i> Meja <?php echo html_escape($nomor_meja); ?> 
                <i class="" style="font-size: 0.8rem; margin-left: 5px;"></i>
            </div>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="container py-3">
        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="pill" href="#tab-makanan">Makanan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tab-minuman">Minuman</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tab-gorengan">Gorengan</a>
            </li>
        </ul>
    </div>
    
    <div class="container mt-3 mb-5">
        <div class="tab-content">
            
            <div id="tab-makanan" class="tab-pane active">
                <h4 class="menu-category-title">Makanan</h4>
                <div class="row">
                    <?php foreach ($makanan as $menu_item): ?>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="menu-card shadow-sm">
                            <img src="<?php echo base_url('assets/img/').html_escape($menu_item['Foto']); ?>" 
                                 class="menu-image" alt="<?php echo html_escape($menu_item['NamaMenu']); ?>">
                            
                            <div class="card-body-menu">
                                <h6 class="card-title font-weight-bold mb-1"><?php echo html_escape($menu_item['NamaMenu']); ?></h6>
                                <p class="card-text text-muted small mb-2" style="height: 36px; overflow: hidden;"><?php echo html_escape($menu_item['Deskripsi']); ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="menu-price"><?php echo number_format($menu_item['Harga'] / 1000, 0, ',', '.').'K'; ?></span>
                                    
                                    <button class="btn-tambah add-to-cart-btn" 
                                            data-id="<?php echo $menu_item['IdMenu']; ?>"
                                            data-nama="<?php echo html_escape($menu_item['NamaMenu']); ?>"
                                            data-harga="<?php echo $menu_item['Harga']; ?>"
                                            data-foto="<?php echo html_escape($menu_item['Foto']); ?>">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="tab-minuman" class="tab-pane fade">
                <h4 class="menu-category-title">Minuman</h4>
                <div class="row">
                    <?php foreach ($minuman as $menu_item): ?>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="menu-card shadow-sm">
                            <img src="<?php echo base_url('assets/img/').html_escape($menu_item['Foto']); ?>" 
                                 class="menu-image" alt="<?php echo html_escape($menu_item['NamaMenu']); ?>">
                            
                            <div class="card-body-menu">
                                <h6 class="card-title font-weight-bold mb-1"><?php echo html_escape($menu_item['NamaMenu']); ?></h6>
                                <p class="card-text text-muted small mb-2" style="height: 36px; overflow: hidden;"><?php echo html_escape($menu_item['Deskripsi']); ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="menu-price"><?php echo number_format($menu_item['Harga'] / 1000, 0, ',', '.').'K'; ?></span>
                                    
                                    <button class="btn-tambah add-to-cart-btn" 
                                            data-id="<?php echo $menu_item['IdMenu']; ?>"
                                            data-nama="<?php echo html_escape($menu_item['NamaMenu']); ?>"
                                            data-harga="<?php echo $menu_item['Harga']; ?>"
                                            data-foto="<?php echo html_escape($menu_item['Foto']); ?>">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div id="tab-gorengan" class="tab-pane fade">
                <h4 class="menu-category-title">Gorengan</h4>
                <div class="row">
                    <?php foreach ($gorengan as $menu_item): ?>
                    <div class="col-6 col-md-3 mb-4">
                        <div class="menu-card shadow-sm">
                            <img src="<?php echo base_url('assets/img/').html_escape($menu_item['Foto']); ?>" 
                                 class="menu-image" alt="<?php echo html_escape($menu_item['NamaMenu']); ?>">
                            
                            <div class="card-body-menu">
                                <h6 class="card-title font-weight-bold mb-1"><?php echo html_escape($menu_item['NamaMenu']); ?></h6>
                                <p class="card-text text-muted small mb-2" style="height: 36px; overflow: hidden;"><?php echo html_escape($menu_item['Deskripsi']); ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="menu-price"><?php echo number_format($menu_item['Harga'] / 1000, 0, ',', '.').'K'; ?></span>
                                    
                                    <button class="btn-tambah add-to-cart-btn" 
                                            data-id="<?php echo $menu_item['IdMenu']; ?>"
                                            data-nama="<?php echo html_escape($menu_item['NamaMenu']); ?>"
                                            data-harga="<?php echo $menu_item['Harga']; ?>"
                                            data-foto="<?php echo html_escape($menu_item['Foto']); ?>">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
        </div>
    </div>

   <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <button class="cart-floating-btn" onclick="showCart()" style="position: relative; width: 60px; height: 60px; border-radius: 50%; background-color: var(--cakyu-orange); color: white; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.3); font-size: 1.5rem; cursor: pointer;">
            🛒
            <span id="cartBadge" style="position: absolute; top: -5px; right: -5px; background-color: #dc3545; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: bold;">0</span>
        </button>
    </div>

    <!-- Cart Modal -->
    <div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
    <div class="cart-modal" id="cartModal">
        <div class="cart-header">
            🛒 Keranjang Belanja
            <button onclick="closeCart()" style="float: right; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">×</button>
        </div>
        
        <div id="cartItems"></div>
        
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total</span>
                <span id="cartTotal">Rp 0</span>
            </div>
            <button class="btn-lanjut" onclick="closeCart()">Lanjut Belanja</button>
            <button class="btn-bayar" onclick="checkout()">Bayar Sekarang</button>
        </div>
    </div>

    <!-- Modal Info Meja -->
    <div class="cart-overlay" id="infoMejaOverlay"></div>
    <div class="cart-modal" id="infoMejaModal">
        <div class="cart-header">
            <i class="fas fa-info-circle"></i> Informasi Meja & Pelanggan
        </div>
        <div style="padding: 30px;">
            
            <div class="card border-0" style="background-color: #f8f9fa; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                <div class="text-center mb-3">
                    <i class="fas fa-chair modal-meja-icon" style="font-size: 3rem; color: #388E3C;"></i>
                </div>
                <div class="text-center">
                    <h5 style="color: #666; margin-bottom: 5px;">Nomor Meja</h5>
                    <h2 class="modal-meja-number" style="color: #388E3C; font-weight: bold; font-size: 2.5rem;">
                        Meja <?php echo html_escape($nomor_meja); ?>
                    </h2>
                </div>
            </div>
            
            <div class="card border-0" style="background-color: #fff8f5; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                <div class="text-center mb-3">
                    <i class="fas fa-user modal-meja-icon" style="font-size: 3rem; color: #FF5733;"></i>
                </div>
                <div class="text-center">
                    <h5 style="color: #666; margin-bottom: 5px;">Nama Pelanggan</h5>
                    <h3 class="modal-user-name" style="color: #333; font-weight: bold;">
                        <?php echo html_escape($this->session->userdata('NamaPelanggan')); ?>
                    </h3>
                </div>
            </div>
            
            <div class="alert alert-warning" style="border-radius: 8px;">
                <i class="fas fa-lock"></i> <strong>Informasi Terkunci</strong><br>
                <small>Nomor meja dan nama pelanggan tidak dapat diubah setelah sesi dimulai untuk konsistensi pesanan.</small>
            </div>

            <button type="button" class="btn-lanjut" onclick="closeInfoMeja()">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
    </div>


    <!-- Modal Riwayat Pesanan -->
    <div class="cart-overlay" id="riwayatOverlay"></div>
    <div class="cart-modal" id="riwayatModal" style="max-height: 80vh;">
        <div class="cart-header">
            <i class="fas fa-history"></i> Riwayat Pesanan Anda
        </div>
        <div id="riwayatContent" style="padding: 20px; overflow-y: auto; max-height: calc(80vh - 60px);">
            <!-- Riwayat will be loaded here -->
        </div>
        <div class="cart-footer">
            <button class="btn-lanjut" onclick="closeRiwayat()">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <script>
        // Cart data structure
        let cart = [];
        
        // Load cart from localStorage on page load
        $(document).ready(function() {
            loadCart();
            
            // Add to cart button click handler
            $('.add-to-cart-btn').click(function() {
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                const harga = $(this).data('harga');
                const foto = $(this).data('foto');
                
                addToCart(id, nama, harga, foto);
            });
            
            // Close cart when clicking overlay
            $('#cartOverlay').click(function() {
                closeCart();
            });
        });
        
        function addToCart(id, nama, harga, foto) {
            // Check if item already exists in cart
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: id,
                    nama: nama,
                    harga: harga,
                    foto: foto,
                    quantity: 1,
                    catatan: '' // Add notes field
                });
            }
            
            saveCart();
            updateCartDisplay();
            showCart();
            
            // Send to server via AJAX
            $.ajax({
                url: '<?php echo site_url("home/add_to_cart_ajax"); ?>',
                method: 'POST',
                data: { id_menu: id },
                success: function(response) {
                    console.log('Item added to server cart');
                }
            });
        }
        
        function updateQuantity(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(id);
                } else {
                    saveCart();
                    updateCartDisplay();
                    
                    // Update server
                    $.ajax({
                        url: '<?php echo site_url("home/update_cart_quantity"); ?>',
                        method: 'POST',
                        data: { 
                            id_menu: id, 
                            quantity: item.quantity,
                            catatan: item.catatan || ''
                        }
                    });
                }
            }
        }
        
        function updateNotes(id, notes) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.catatan = notes;
                saveCart();
                
                // Update server
                $.ajax({
                    url: '<?php echo site_url("home/update_cart_notes"); ?>',
                    method: 'POST',
                    data: { 
                        id_menu: id, 
                        catatan: notes
                    }
                });
            }
        }
        
        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            saveCart();
            updateCartDisplay();
            
            // Remove from server
            $.ajax({
                url: '<?php echo site_url("home/remove_from_cart"); ?>',
                method: 'POST',
                data: { id_menu: id }
            });
        }
        function updateCartDisplay() {
            const cartItemsDiv = $('#cartItems');
            cartItemsDiv.empty();
            
            if (cart.length === 0) {
                cartItemsDiv.html('<div class="cart-empty">Keranjang Anda kosong</div>');
                $('#cartTotal').text('Rp 0');
                $('#cartBadge').hide();
                return;
            }
            
            let total = 0;
            
            cart.forEach(item => {
                const subtotal = item.harga * item.quantity;
                total += subtotal;
                
                const itemClass = item.catatan ? 'cart-item has-notes' : 'cart-item';
                
                const itemHtml = `
                    <div class="${itemClass}">
                        <div class="cart-item-header">
                            <img src="<?php echo base_url('assets/img/'); ?>${item.foto}" class="cart-item-image" alt="${item.nama}">
                            <div class="cart-item-info">
                                <div class="cart-item-name">${item.nama}</div>
                                <div class="cart-item-price">${formatRupiah(item.harga)}</div>
                            </div>
                            <div class="cart-item-quantity">
                                <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                                <span class="qty-display">${item.quantity}x</span>
                                <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                            </div>
                            <span class="delete-item" onclick="removeFromCart(${item.id})">×</span>
                        </div>
                        <div class="cart-item-notes">
                            <div class="notes-label">
                                <i class="fas fa-sticky-note"></i> Catatan khusus (opsional)
                            </div>
                            <input type="text" 
                                   class="notes-input" 
                                   placeholder="Contoh: tidak pedas, tanpa bawang..."
                                   value="${item.catatan || ''}"
                                   onchange="updateNotes(${item.id}, this.value)"
                                   maxlength="200">
                        </div>
                    </div>
                `;
                cartItemsDiv.append(itemHtml);
            });
            
            $('#cartTotal').text(formatRupiah(total));
            
            // Update badge counter
            let totalItems = 0;
            cart.forEach(item => {
                totalItems += item.quantity;
            });
            
            // Update badge dan hide jika 0
            if (totalItems > 0) {
                $('#cartBadge').text(totalItems).show();
            } else {
                $('#cartBadge').hide();
            }
        }
        
        function showCart() {
            $('#cartModal').addClass('show');
            $('#cartOverlay').addClass('show');
        }
        
        function closeCart() {
            $('#cartModal').removeClass('show');
            $('#cartOverlay').removeClass('show');
        }
        
        function checkout() {
            if (cart.length === 0) {
                alert('Keranjang Anda kosong!');
                return;
            }
            
            // Redirect to checkout page
            window.location.href = '<?php echo site_url("home/checkout"); ?>';
        }
        
        function saveCart() {
            localStorage.setItem('cakyuCart', JSON.stringify(cart));
        }
        
        function loadCart() {
            const savedCart = localStorage.getItem('cakyuCart');
            if (savedCart) {
                cart = JSON.parse(savedCart);
                updateCartDisplay();
            }
        }
        
        function formatRupiah(number) {
            return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        // Function untuk show/hide Info Meja Modal
        function showInfoMeja() {
            $('#infoMejaModal').addClass('show');
            $('#infoMejaOverlay').addClass('show');
        }
        
        function closeInfoMeja() {
            $('#infoMejaModal').removeClass('show');
            $('#infoMejaOverlay').removeClass('show');
        }
        
        // Function untuk show Riwayat Pesanan
        function showRiwayatPesanan() {
            $('#riwayatModal').addClass('show');
            $('#riwayatOverlay').addClass('show');
            loadRiwayatPesanan();
        }
        
        function closeRiwayat() {
            $('#riwayatModal').removeClass('show');
            $('#riwayatOverlay').removeClass('show');
        }
        // Tambahkan fungsi ini di bagian script v_home.php

// Fungsi untuk sinkronisasi cart sebelum checkout
function syncCartToServer() {
    return new Promise((resolve, reject) => {
        if (cart.length === 0) {
            reject('Keranjang kosong');
            return;
        }
        
        // Kirim seluruh data cart ke server
        $.ajax({
            url: '<?php echo site_url("home/sync_cart"); ?>',
            method: 'POST',
            data: { 
                cart_data: JSON.stringify(cart)
            },
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    resolve(result);
                } else {
                    reject(result.message);
                }
            },
            error: function() {
                reject('Gagal sinkronisasi');
            }
        });
    });
}

// Update fungsi checkout
function checkout() {
    if (cart.length === 0) {
        alert('Keranjang Anda kosong!');
        return;
    }
    
    // Tampilkan loading
    const btnBayar = $('.btn-bayar');
    const originalText = btnBayar.html();
    btnBayar.html('<i class="fas fa-spinner fa-spin"></i> Menyinkronkan...').prop('disabled', true);
    
    // Sinkronkan cart ke server dulu
    syncCartToServer()
        .then(() => {
            // Redirect ke checkout setelah sinkronisasi berhasil
            window.location.href = '<?php echo site_url("home/checkout"); ?>';
        })
        .catch((error) => {
            alert('Gagal menyinkronkan keranjang: ' + error);
            btnBayar.html(originalText).prop('disabled', false);
        });
}

// Update fungsi updateNotes untuk autosave
let notesTimeout = {};

function updateNotes(id, notes) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.catatan = notes;
        saveCart();
        
        // Debounce: tunggu 1 detik setelah user berhenti mengetik
        clearTimeout(notesTimeout[id]);
        notesTimeout[id] = setTimeout(() => {
            // Update server
            $.ajax({
                url: '<?php echo site_url("home/update_cart_notes"); ?>',
                method: 'POST',
                data: { 
                    id_menu: id, 
                    catatan: notes
                }
            });
        }, 1000);
    }
}

// Sinkronisasi otomatis saat update quantity
function updateQuantity(id, change) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(id);
        } else {
            saveCart();
            updateCartDisplay();
            
            // Update server dengan debounce
            clearTimeout(notesTimeout['qty_' + id]);
            notesTimeout['qty_' + id] = setTimeout(() => {
                $.ajax({
                    url: '<?php echo site_url("home/update_cart_quantity"); ?>',
                    method: 'POST',
                    data: { 
                        id_menu: id, 
                        quantity: item.quantity,
                        catatan: item.catatan || ''
                    }
                });
            }, 500);
        }
    }
}
        
        // Load Riwayat Pesanan via AJAX
        function loadRiwayatPesanan() {
            $('#riwayatContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading...</div>');
            
            $.ajax({
                url: '<?php echo site_url("home/get_riwayat_ajax"); ?>',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        let html = '';
                        response.data.forEach(function(order) {
                            // Status badge
                            let statusClass = '';
                            let statusIcon = '';
                            if (order.Status === 'Menunggu Konfirmasi') {
                                statusClass = 'status-menunggu';
                                statusIcon = '⏱️';
                            } else if (order.Status === 'Diproses') {
                                statusClass = 'status-diproses';
                                statusIcon = '👨‍🍳';
                            } else if (order.Status === 'Selesai') {
                                statusClass = 'status-selesai';
                                statusIcon = '✅';
                            } else {
                                statusClass = 'status-dibatalkan';
                                statusIcon = '❌';
                            }
                            
                            // Metode bayar icon
                            let metodeIcon = '';
                            if (order.Metode === 'QRIS') {
                                metodeIcon = '📱 QRIS';
                            } else if (order.Metode === 'COD') {
                                metodeIcon = '💵 Cash';
                            } else {
                                metodeIcon = order.Metode || '-';
                            }
                            
                            html += `
                                <div class="riwayat-item">
                                    <div class="riwayat-header">
                                        <span class="riwayat-id">#Order-${String(order.IdOrder).padStart(4, '0')}</span>
                                        <span class="riwayat-status ${statusClass}">${statusIcon} ${order.Status}</span>
                                    </div>
                                    <div class="riwayat-info">
                                        📅 ${order.TanggalOrder}
                                    </div>
                                    <div class="riwayat-info">
                                        💳 ${metodeIcon} • ${order.total_items} item
                                    </div>
                                    ${order.Catatan ? `<div class="riwayat-info">📝 ${order.Catatan}</div>` : ''}
                                    <div class="riwayat-total">
                                        Total: Rp ${parseInt(order.TotalHarga).toLocaleString('id-ID')}
                                    </div>
                                </div>
                            `;
                        });
                        $('#riwayatContent').html(html);
                    } else {
                        $('#riwayatContent').html(`
                            <div class="empty-riwayat">
                                <i class="fas fa-receipt"></i>
                                <h5>Belum Ada Riwayat Pesanan</h5>
                                <p>Pesanan Anda akan muncul di sini</p>
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#riwayatContent').html(`
                        <div class="empty-riwayat">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h5>Gagal Memuat Riwayat</h5>
                            <p>Silakan coba lagi</p>
                        </div>
                    `);
                }
            });
        }
        
        // Close overlay when clicking on it
        $('#infoMejaOverlay').click(function() {
            closeInfoMeja();
        });
        
        $('#riwayatOverlay').click(function() {
            closeRiwayat();
        });
    </script>
</body>
</html>