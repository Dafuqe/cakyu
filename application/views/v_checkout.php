<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <title>Checkout - Cakyu Order</title>
    <meta name="theme-color" content="#FF5733">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <!-- TAMBAH: Load Snap.js dari Midtrans -->
    <?php if (!empty($snap_token)): ?>
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="Mid-client-GP5LOPdW2T8Sp7_E"></script>
    <!-- Untuk production gunakan: https://app.midtrans.com/snap/snap.js -->
    <?php endif; ?>
    
    <style>
        /* ... STYLE TETAP SAMA DENGAN YANG LAMA ... */
        :root {
            --cakyu-orange: #FF5733;
            --cakyu-gray: #E0E0E0;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .header-top {
            background-color: white;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .meja-tag {
            background-color: #388E3C;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .checkout-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px 15px 120px;
        }
        
        .order-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #f0f0f0;
        }
        
        .section-title {
            font-size: 1.15rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .section-title i {
            color: var(--cakyu-orange);
        }
        
        .order-item {
            display: flex;
            align-items: flex-start;
            padding: 15px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 15px;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .item-info {
            flex: 1;
            min-width: 0;
        }
        
        .item-name {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
            font-size: 0.95rem;
        }
        
        .item-price {
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 3px;
        }
        
        .item-qty {
            color: #666;
            font-size: 0.9rem;
            margin-left: 15px;
            flex-shrink: 0;
            background-color: #f5f5f5;
            padding: 4px 10px;
            border-radius: 5px;
            font-weight: 600;
        }
        
        .item-subtotal {
            font-weight: bold;
            text-align: right;
            min-width: 90px;
            flex-shrink: 0;
            color: #333;
            font-size: 0.95rem;
        }
        
        .item-notes {
            background-color: #fff8f5;
            border-left: 3px solid var(--cakyu-orange);
            padding: 8px 12px;
            margin-top: 8px;
            border-radius: 5px;
            font-size: 0.85rem;
            color: #666;
        }
        
        .item-notes-icon {
            color: var(--cakyu-orange);
            margin-right: 5px;
        }
        
        .total-section {
            padding-top: 15px;
            margin-top: 15px;
            border-top: 2px solid #f0f0f0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
        }
        
        .total-label {
            font-size: 1.25rem;
            font-weight: bold;
            color: #333;
        }
        
        .total-amount {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--cakyu-orange);
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .info-value {
            font-weight: 600;
            color: #333;
            text-align: right;
        }
        
        .payment-methods {
            display: grid;
            gap: 12px;
        }
        
        .payment-option {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            background-color: white;
        }
        
        .payment-option:hover {
            border-color: var(--cakyu-orange);
            background-color: #fff5f3;
            transform: translateX(2px);
        }
        
        .payment-option input[type="radio"] {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--cakyu-orange);
        }
        
        .payment-option.selected {
            border-color: var(--cakyu-orange);
            background-color: #fff5f3;
            box-shadow: 0 2px 8px rgba(255, 87, 51, 0.2);
        }
        
        .payment-icon {
            width: 45px;
            height: 45px;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
            border-radius: 10px;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .payment-info {
            flex: 1;
        }
        
        .payment-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
            font-size: 0.95rem;
        }
        
        .payment-desc {
            font-size: 0.8rem;
            color: #666;
        }
        
        .qris-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #e0e0e0;
            display: none;
            text-align: center;
        }
        
        .qris-section.show {
            display: block;
            animation: slideDown 0.3s ease-in-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .qris-title {
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            font-size: 1rem;
        }
        
        .qris-image {
            max-width: 280px;
            width: 100%;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            padding: 15px;
            background-color: white;
            margin: 15px auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .qris-instruction {
            background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
            padding: 20px;
            border-radius: 10px;
            margin-top: 15px;
            text-align: left;
        }
        
        .qris-instruction h6 {
            color: #1976D2;
            font-weight: bold;
            margin-bottom: 12px;
            font-size: 0.95rem;
        }
        
        .qris-instruction ol {
            margin: 0;
            padding-left: 20px;
        }
        
        .qris-instruction li {
            margin-bottom: 8px;
            color: #333;
            font-size: 0.85rem;
            line-height: 1.5;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.9rem;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--cakyu-orange);
            box-shadow: 0 0 0 0.2rem rgba(255, 87, 51, 0.1);
        }
        
        .bottom-action {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            padding: 12px 20px;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.1);
            z-index: 99;
        }
        
        .btn-confirm {
            background-color: var(--cakyu-orange);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            width: 100%;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        
        .btn-confirm:hover:not(:disabled) {
            background-color: #E64A2E;
        }
        
        .btn-confirm:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        
        .btn-back {
            background-color: white;
            color: var(--cakyu-orange);
            font-weight: 600;
            border: 2px solid var(--cakyu-orange);
            border-radius: 8px;
            padding: 8px 15px;
            width: 100%;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-top: 8px;
            transition: all 0.3s;
        }
        
        .btn-back:hover {
            background-color: #fff5f3;
            text-decoration: none;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-cart-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .required-note {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 10px;
            font-style: italic;
        }
        
        .alert-warning {
            background-color: #FFF3CD;
            border: 1px solid #FFE69C;
            border-radius: 8px;
            color: #856404;
        }
        
        @media (max-width: 576px) {
            .checkout-container {
                padding: 15px 10px 100px;
            }
            
            .order-card {
                padding: 15px;
            }
            
            .item-image {
                width: 60px;
                height: 60px;
            }
            
            .item-name {
                font-size: 0.9rem;
            }
            
            .item-subtotal {
                min-width: 70px;
                font-size: 0.9rem;
            }
            
            .total-label {
                font-size: 1.1rem;
            }
            
            .total-amount {
                font-size: 1.3rem;
            }
            
            .payment-icon {
                width: 40px;
                height: 40px;
            }
            
            .qris-instruction {
                padding: 15px;
            }
            
            .header-top h3 {
                font-size: 1.3rem;
            }
        }
        
        @media (min-width: 768px) {
            .checkout-container {
                padding: 30px 20px 120px;
            }
        }
    </style>
</head>
<body>
    
    <!-- Header -->
    <div class="header-top d-flex justify-content-between align-items-center">
        <h3 class="mb-0">🛒 Checkout</h3>
        <span class="meja-tag">Meja <?php echo html_escape($nomor_meja); ?></span>
    </div>

    <div class="checkout-container">
        
        <?php if (empty($order_details)): ?>
            <!-- Empty Cart State -->
            <div class="order-card">
                <div class="empty-cart">
                    <div class="empty-cart-icon">🛒</div>
                    <h5>Keranjang Anda Kosong</h5>
                    <p class="text-muted">Silakan tambahkan menu terlebih dahulu</p>
                    <a href="<?php echo site_url('home/menu'); ?>" class="btn-back">
                        ← Kembali ke Menu
                    </a>
                </div>
            </div>
        <?php else: ?>
            
            <form action="<?php echo site_url('home/confirm_order'); ?>" method="post" id="checkoutForm">
                
                <!-- Pesanan Section -->
                <div class="order-card">
                    <h5 class="section-title">
                        <i class="fas fa-shopping-bag"></i> Pesanan Anda
                    </h5>
                    
                    <?php foreach ($order_details as $item): ?>
                    <div class="order-item">
                        <img src="<?php echo base_url('assets/img/').html_escape($item['Foto']); ?>" 
                             class="item-image" 
                             alt="<?php echo html_escape($item['NamaMenu']); ?>">
                        
                        <div class="item-info">
                            <div class="item-name"><?php echo html_escape($item['NamaMenu']); ?></div>
                            <div class="item-price">
                                Rp <?php echo number_format($item['Harga'], 0, ',', '.'); ?>
                            </div>
                            
                            <?php if (!empty($item['Catatan'])): ?>
                            <div class="item-notes">
                                <i class="fas fa-sticky-note item-notes-icon"></i>
                                <strong>Catatan:</strong> <?php echo html_escape($item['Catatan']); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="item-qty">
                            <?php echo $item['Jumlah']; ?>x
                        </div>
                        
                        <div class="item-subtotal">
                            Rp <?php echo number_format($item['SubTotal'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="total-section">
                        <div class="total-row">
                            <span class="total-label">Total Pembayaran</span>
                            <span class="total-amount">
                                Rp <?php echo number_format($order['TotalHarga'], 0, ',', '.'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Pesanan -->
                <div class="order-card">
                    <h5 class="section-title">
                        <i class="fas fa-info-circle"></i> Informasi Pesanan
                    </h5>
                    <div class="info-row">
                        <span class="info-label">Nomor Meja</span>
                        <span class="info-value">Meja <?php echo html_escape($nomor_meja); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Pelanggan</span>
                        <span class="info-value"><?php echo html_escape($this->session->userdata('NamaPelanggan')); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Waktu Order</span>
                        <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($order['TanggalOrder'])); ?></span>
                    </div>
                </div>
                
                <!-- Metode Pembayaran -->
                <div class="order-card">
                    <h5 class="section-title">
                        <i class="fas fa-credit-card"></i> Metode Pembayaran
                    </h5>
                    
                    <div class="payment-methods">
                        
                        <!-- TAMBAH: Midtrans Payment -->
                        <?php if (!empty($snap_token)): ?>
                        <label class="payment-option" for="midtrans">
                            <input type="radio" name="metode_bayar" id="midtrans" value="Midtrans" required>
                            <div class="payment-icon">💳</div>
                            <div class="payment-info">
                                <div class="payment-name">Transfer (Kartu Kredit/E-Wallet)</div>
                                <div class="payment-desc">Bayar dengan berbagai metode online</div>
                            </div>
                        </label>
                        <?php endif; ?>
                        
                        <!-- QRIS -->
                        <label class="payment-option" for="qris">
                            <input type="radio" name="metode_bayar" id="qris" value="QRIS" required>
                            <div class="payment-icon">📱</div>
                            <div class="payment-info">
                                <div class="payment-name">QRIS</div>
                                <div class="payment-desc">Scan & bayar dengan aplikasi e-wallet</div>
                            </div>
                        </label>
                        
                        <!-- Cash on Delivery -->
                        <label class="payment-option" for="cod">
                            <input type="radio" name="metode_bayar" id="cod" value="COD" required>
                            <div class="payment-icon">💵</div>
                            <div class="payment-info">
                                <div class="payment-name">Cash (Bayar di Tempat)</div>
                                <div class="payment-desc">Bayar tunai kepada kasir</div>
                            </div>
                        </label>
                    </div>
                    
                    <p class="required-note">* Pilih metode pembayaran untuk melanjutkan</p>
                    
                    <!-- QRIS Section -->
                    <div class="qris-section" id="qrisSection">
                        <div class="qris-title">📱 Scan QRIS untuk Pembayaran</div>
                        
                        <?php if (!empty($qris_image)): ?>
                            <img src="<?php echo base_url('assets/img/qris/').html_escape($qris_image); ?>" 
                                 alt="QRIS Code" class="qris-image">
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> QRIS belum tersedia. Silakan pilih metode pembayaran lain atau hubungi admin.
                            </div>
                        <?php endif; ?>
                        
                        <div class="qris-instruction">
                            <h6>📋 Cara Pembayaran:</h6>
                            <ol>
                                <li>Buka aplikasi e-wallet Anda (GoPay, OVO, DANA, ShopeePay, dll)</li>
                                <li>Pilih menu "Scan QR" atau "Bayar"</li>
                                <li>Scan kode QR di atas</li>
                                <li>Masukkan nominal: <strong>Rp <?php echo number_format($order['TotalHarga'], 0, ',', '.'); ?></strong></li>
                                <li>Konfirmasi pembayaran di aplikasi</li>
                                <li>Klik tombol "Konfirmasi Pesanan" setelah pembayaran berhasil</li>
                            </ol>
                        </div>
                    </div>
                </div>
                
                <!-- Catatan Tambahan -->
                <div class="order-card">
                    <h5 class="section-title">
                        <i class="fas fa-edit"></i> Catatan Tambahan (Opsional)
                    </h5>
                    <small class="text-muted d-block mb-3">
                        Catatan untuk keseluruhan pesanan. Untuk catatan khusus per menu, tambahkan di keranjang.
                    </small>
                    <textarea name="catatan" 
                              class="form-control" 
                              rows="3" 
                              placeholder="Contoh: pesan untuk diantar pukul 19:00, request nasi putih tambahan, dll"
                              maxlength="500"></textarea>
                </div>
                
                <!-- Hidden field untuk transaction_id Midtrans -->
                <input type="hidden" name="transaction_id" id="transaction_id" value="">
                
            </form>
            
        <?php endif; ?>
        
    </div>

    <!-- Bottom Action Bar -->
    <?php if (!empty($order_details)): ?>
    <div class="bottom-action">
        <button type="button" class="btn-confirm" id="btnConfirm" disabled onclick="processPayment()">
            ✅ Konfirmasi Pesanan
        </button>
        <a href="<?php echo site_url('home/menu'); ?>" class="btn-back">
            ← Kembali ke Menu
        </a>
    </div>
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <script>
        // TAMBAH: Snap Token dari server
        const snapToken = '<?php echo isset($snap_token) ? $snap_token : ''; ?>';
        let selectedPaymentMethod = null;
        
        $(document).ready(function() {
            // Payment method selection
            $('input[name="metode_bayar"]').on('change', function() {
                selectedPaymentMethod = $(this).val();
                
                // Remove selected class from all options
                $('.payment-option').removeClass('selected');
                
                // Add selected class to chosen option
                $(this).closest('.payment-option').addClass('selected');
                
                // Show/hide QRIS section
                if (selectedPaymentMethod === 'QRIS') {
                    $('#qrisSection').addClass('show');
                } else {
                    $('#qrisSection').removeClass('show');
                }
                
                // Enable confirm button
                $('#btnConfirm').prop('disabled', false);
            });
        });
        
        // TAMBAH: Function untuk proses pembayaran
        function processPayment() {
            if (!selectedPaymentMethod) {
                alert('⚠️ Silakan pilih metode pembayaran!');
                return;
            }
            
            // Jika pilih Midtrans, buka Snap popup
            if (selectedPaymentMethod === 'Midtrans' && snapToken) {
                $('#btnConfirm').html('<i class="fas fa-spinner fa-spin"></i> Memproses...').prop('disabled', true);
                
                snap.pay(snapToken, {
                    onSuccess: function(result) {
                        console.log('Payment success:', result);
                        // Set transaction_id ke hidden field
                        $('#transaction_id').val(result.transaction_id);
                        // Submit form
                        localStorage.removeItem('cakyuCart');
                        $('#checkoutForm').submit();
                    },
                    onPending: function(result) {
                        console.log('Payment pending:', result);
                        $('#transaction_id').val(result.transaction_id);
                        localStorage.removeItem('cakyuCart');
                        $('#checkoutForm').submit();
                    },
                    onError: function(result) {
                        console.log('Payment error:', result);
                        alert('❌ Pembayaran gagal! Silakan coba lagi.');
                        $('#btnConfirm').html('✅ Konfirmasi Pesanan').prop('disabled', false);
                    },
                    onClose: function() {
                        console.log('Customer closed the popup');
                        $('#btnConfirm').html('✅ Konfirmasi Pesanan').prop('disabled', false);
                    }
                });
            }
            // Jika pilih QRIS atau COD, submit form langsung
            else {
                if (selectedPaymentMethod === 'QRIS') {
                    const confirmed = confirm('📱 Apakah Anda sudah menyelesaikan pembayaran via QRIS?');
                    if (!confirmed) {
                        return;
                    }
                }
                
                $('#btnConfirm').html('<i class="fas fa-spinner fa-spin"></i> Memproses...').prop('disabled', true);
                localStorage.removeItem('cakyuCart');
                $('#checkoutForm').submit();
            }
        }
    </script>
</body>
</html>