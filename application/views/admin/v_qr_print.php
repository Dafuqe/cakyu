<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print QR Code - Cakyu Order</title>
    <style>
        @media print {
            .no-print { display: none; }
            .page-break { page-break-after: always; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .print-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .qr-print-card {
            background: white;
            border: 3px solid #FF5733;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            break-inside: avoid;
        }
        
        .restaurant-name {
            color: #FF5733;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .table-number {
            background: linear-gradient(135deg, #FF5733 0%, #ff7961 100%);
            color: white;
            font-size: 3rem;
            font-weight: bold;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .qr-image {
            width: 250px;
            height: 250px;
            margin: 20px auto;
            border: 3px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            background: white;
        }
        
        .instruction {
            background: #E3F2FD;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .instruction h4 {
            color: #1976D2;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        
        .instruction ol {
            text-align: left;
            margin: 0;
            padding-left: 25px;
            color: #333;
        }
        
        .instruction li {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(76,175,80,0.3);
            z-index: 1000;
        }
        
        .print-button:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        .footer-text {
            text-align: center;
            color: #666;
            margin-top: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<button onclick="window.print()" class="print-button no-print">
    🖨️ Print Sekarang
</button>

<div class="print-container">
    
    <?php if ($mode == 'single'): ?>
        <!-- Single QR Card -->
        <?php 
            $nomor = $meja['nomor_meja'];
            $qr_url = site_url('home/scan/' . $nomor);
            $qr_image = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=" . urlencode($qr_url);
        ?>
        
        <div class="qr-print-card">
            <div class="restaurant-name">CAKYU ORDER</div>
            <div class="table-number">🪑 Meja <?php echo $nomor; ?></div>
            
            <img src="<?php echo $qr_image; ?>" 
                 class="qr-image" 
                 alt="QR Code Meja <?php echo $nomor; ?>">
            
            <div class="instruction">
                <h4>📱 Cara Pesan:</h4>
                <ol>
                    <li>Scan QR code ini dengan kamera HP</li>
                    <li>Masukkan nama Anda</li>
                    <li>Pilih menu yang diinginkan</li>
                    <li>Checkout dan bayar</li>
                    <li>Tunggu pesanan diantar 😊</li>
                </ol>
            </div>
            
            <div class="footer-text">
                💡 Tidak perlu aplikasi khusus, cukup scan dengan kamera!
            </div>
        </div>
        
    <?php else: ?>
        <!-- Multiple QR Cards -->
        <?php foreach ($daftar_meja as $index => $meja): 
            $nomor = $meja['nomor_meja'];
            $qr_url = site_url('home/scan/' . $nomor);
            $qr_image = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=" . urlencode($qr_url);
        ?>
        
        <div class="qr-print-card <?php echo ($index % 4 == 3) ? 'page-break' : ''; ?>">
            <div class="restaurant-name">CAKYU ORDER</div>
            <div class="table-number">🪑 Meja <?php echo $nomor; ?></div>
            
            <img src="<?php echo $qr_image; ?>" 
                 class="qr-image" 
                 alt="QR Code Meja <?php echo $nomor; ?>">
            
            <div class="instruction">
                <h4>📱 Cara Pesan:</h4>
                <ol>
                    <li>Scan QR code dengan kamera</li>
                    <li>Masukkan nama Anda</li>
                    <li>Pilih & pesan menu</li>
                    <li>Checkout dan bayar</li>
                </ol>
            </div>
        </div>
        
        <?php endforeach; ?>
    <?php endif; ?>
    
</div>

<script>
// Auto print when page loads (optional)
// window.onload = function() { window.print(); }
</script>

</body>
</html>