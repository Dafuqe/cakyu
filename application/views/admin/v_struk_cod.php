<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Order #<?php echo $order['IdOrder']; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        @page {
            size: 80mm auto;
            margin: 5mm;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
            background: #f5f5f5;
        }
        
        .struk-container {
            max-width: 80mm;
            margin: 0 auto;
            background: white;
            padding: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .header h2 {
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 5px 0;
            font-family: Arial, sans-serif;
        }
        
        .header p {
            margin: 2px 0;
            font-size: 11px;
        }
        
        .info-section {
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        
        .info-label {
            font-weight: bold;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        
        .divider-double {
            border-top: 2px solid #000;
            margin: 10px 0;
        }
        
        .items-table {
            width: 100%;
            margin-bottom: 10px;
        }
        
        .items-table th {
            border-bottom: 1px solid #000;
            padding: 5px 0;
            text-align: left;
            font-weight: bold;
        }
        
        .items-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        
        .item-name {
            font-weight: bold;
        }
        
        .item-note {
            font-size: 10px;
            font-style: italic;
            color: #666;
            margin-top: 2px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-section {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #000;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 14px;
        }
        
        .total-row.grand-total {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px dashed #000;
            padding-top: 8px;
            margin-top: 8px;
        }
        
        .payment-info {
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 10px;
            margin: 15px 0;
            text-align: center;
        }
        
        .payment-method {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .payment-status {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 3px;
            display: inline-block;
            margin-top: 5px;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 11px;
        }
        
        .footer p {
            margin: 3px 0;
        }
        
        .thank-you {
            font-weight: bold;
            font-size: 14px;
            margin: 10px 0;
        }
        
        .no-print {
            text-align: center;
            margin: 20px 0;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .struk-container {
                box-shadow: none;
                padding: 5mm;
                max-width: 100%;
            }
            
            .no-print {
                display: none !important;
            }
            
            .payment-info {
                background: white;
                border: 2px solid #000;
            }
        }
        
        @media screen {
            .struk-container {
                margin-top: 20px;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- Header -->
        <div class="header">
            <h2>🍜 CAKYU RESTO</h2>
            <p>Jl. Nusa Indah No.110,Condongcatur,Depok,Sleman,Daerah Istimewa Yogyakarta</p>
            <p>Telp: (0274) 123456</p>
            <p>www.cakyuresto.com</p>
        </div>
        
        <!-- Info Pesanan -->
        <div class="info-section">
            <div class="info-row">
                <span class="info-label">No. Pesanan:</span>
                <span>#<?php echo str_pad($order['IdOrder'], 5, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span><?php echo date('d/m/Y H:i', strtotime($order['TanggalOrder'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">No. Meja:</span>
                <span><strong>Meja <?php echo $customer['NomorMeja']; ?></strong></span>
            </div>
            <div class="info-row">
                <span class="info-label">Pelanggan:</span>
                <span><?php echo $customer['NamaPelanggan']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir:</span>
                <span><?php echo $this->session->userdata('Username'); ?></span>
            </div>
        </div>
        
        <div class="divider-double"></div>
        
        <!-- Daftar Item -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Item</th>
                    <th style="width: 15%;" class="text-right">Qty</th>
                    <th style="width: 35%;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($order_details as $item): 
                    $subtotal = $item['SubTotal'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td>
                        <div class="item-name"><?php echo $item['NamaMenu']; ?></div>
                        <div style="font-size: 10px; color: #666;">
                            @Rp <?php echo number_format($item['Harga'], 0, ',', '.'); ?>
                        </div>
                        <?php if (!empty($item['Catatan'])): ?>
                        <div class="item-note">
                            <i class="fas fa-sticky-note"></i> <?php echo $item['Catatan']; ?>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <strong><?php echo $item['Jumlah']; ?>x</strong>
                    </td>
                    <td class="text-right">
                        <strong>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></strong>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="divider-double"></div>
        
        <!-- Total -->
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
            </div>
            <div class="total-row">
                <span>Pajak (0%):</span>
                <span>Rp 0</span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL BAYAR:</span>
                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
            </div>
        </div>
        
        <?php if (!empty($order['Catatan'])): ?>
        <div style="background: #fff3cd; padding: 10px; margin: 10px 0; border: 1px dashed #856404;">
            <strong>📝 Catatan Pesanan:</strong>
            <p style="margin: 5px 0 0 0; font-style: italic;"><?php echo $order['Catatan']; ?></p>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="footer">
            <p class="thank-you">✨ TERIMA KASIH ✨</p>
            <p>Atas kunjungan Anda di Cakyu Resto</p>
            <p>Sampai jumpa lagi!</p>
            <div class="divider"></div>
            <p style="font-size: 10px; margin-top: 10px;">
                Dicetak: <?php echo date('d/m/Y H:i:s'); ?>
            </p>
            <p style="font-size: 10px;">
                Struk ini adalah bukti pemesanan yang sah
            </p>
        </div>
    </div>
    
    <!-- Tombol Print (tidak akan muncul saat print) -->
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary btn-lg">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <a href="<?php echo site_url('admin/orders'); ?>" class="btn btn-secondary btn-lg">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <script>
        // Auto print saat halaman dibuka (opsional, bisa diaktifkan jika diinginkan)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>