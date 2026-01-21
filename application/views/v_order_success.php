<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Cakyu Order</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <style>
        :root {
            --cakyu-orange: #FF5733;
            --cakyu-green: #388E3C;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .success-container {
            max-width: 500px;
            width: 90%;
            margin: 20px;
        }
        .success-card {
            background-color: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--cakyu-green) 0%, #66bb6a 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            animation: scaleIn 0.5s ease-out 0.2s both;
        }
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        .success-icon svg {
            width: 50px;
            height: 50px;
            stroke: white;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
            animation: drawCheck 0.8s ease-out 0.5s forwards;
        }
        @keyframes drawCheck {
            to {
                stroke-dashoffset: 0;
            }
        }
        .success-title {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .success-message {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .order-info {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }
        .order-info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .order-info-row:last-child {
            border-bottom: none;
        }
        .order-info-label {
            color: #666;
            font-weight: 500;
        }
        .order-info-value {
            color: #333;
            font-weight: bold;
        }
        .status-badge {
            display: inline-block;
            background: linear-gradient(135deg, #FFA726 0%, var(--cakyu-orange) 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn-home {
            background: linear-gradient(135deg, var(--cakyu-orange) 0%, #ff7961 100%);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 12px;
            padding: 15px 40px;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(255, 87, 51, 0.3);
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 87, 51, 0.4);
            color: white;
            text-decoration: none;
        }
        .btn-secondary {
            background-color: white;
            color: var(--cakyu-orange);
            font-weight: bold;
            border: 2px solid var(--cakyu-orange);
            border-radius: 12px;
            padding: 12px 30px;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            background-color: var(--cakyu-orange);
            color: white;
            text-decoration: none;
        }
        .decoration-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }
        .circle-1 {
            width: 200px;
            height: 200px;
            top: -50px;
            left: -50px;
        }
        .circle-2 {
            width: 150px;
            height: 150px;
            bottom: -30px;
            right: -30px;
        }
    </style>
</head>
<body>
    
    <div class="decoration-circle circle-1"></div>
    <div class="decoration-circle circle-2"></div>
    
    <div class="success-container">
        <div class="success-card">
            <div class="success-icon">
                <svg viewBox="0 0 52 52">
                    <polyline points="14 27 22 35 38 19"/>
                </svg>
            </div>
            
            <h1 class="success-title">Pesanan Berhasil!</h1>
            
            <p class="success-message">
                Terima kasih! Pesanan Anda telah diterima dan sedang diproses oleh dapur kami.
            </p>
            
            <div class="status-badge">
                ⏱️ Menunggu Konfirmasi
            </div>
            
            <div class="order-info">
                <div class="order-info-row">
                    <span class="order-info-label">Nomor Meja:</span>
                    <span class="order-info-value">Meja <?php echo $this->session->userdata('NomorMeja'); ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Nama:</span>
                    <span class="order-info-value"><?php echo $this->session->userdata('NamaPelanggan'); ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Waktu Order:</span>
                    <span class="order-info-value"><?php echo date('d/m/Y H:i'); ?></span>
                </div>
            </div>
            
            <p style="color: #999; font-size: 0.95rem; margin-bottom: 25px;">
                🔔 Pesanan Anda akan segera diproses. Mohon tunggu konfirmasi dari staff kami.
            </p>
            
            <a href="<?php echo site_url('home/menu'); ?>" class="btn-home">
                Kembali ke Menu
            </a>
            
            <br>
            
            <a href="<?php echo site_url('home/order_history'); ?>" class="btn-secondary">
                Lihat Riwayat Pesanan
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script>
        localStorage.removeItem('cakyuCart');
        
    </script>
</body>
</html>