<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Cakyu Order</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <style>
        :root {
            --cakyu-orange: #FF5733;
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
        }
        .meja-tag {
            background-color: #388E3C;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .history-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 15px;
        }
        .order-history-card {
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s;
        }
        .order-history-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .order-id {
            font-weight: bold;
            color: #333;
        }
        .order-status {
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
        .order-date {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .order-items {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px solid #f0f0f0;
        }
        .total-label {
            color: #666;
        }
        .total-amount {
            font-size: 1.25rem;
            font-weight: bold;
            color: var(--cakyu-orange);
        }
        .empty-history {
            text-align: center;
            padding: 60px 20px;
            background-color: white;
            border-radius: 10px;
        }
        .empty-icon {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }
        .btn-back {
            background-color: var(--cakyu-orange);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    
    <div class="header-top d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Riwayat Pesanan</h3>
        <span class="meja-tag">Meja <?php echo html_escape($nomor_meja); ?></span>
    </div>

    <div class="history-container">
        
        <?php if (empty($order_history)): ?>
            <div class="empty-history">
                <div class="empty-icon">📋</div>
                <h5>Belum Ada Riwayat Pesanan</h5>
                <p class="text-muted">Pesanan Anda akan muncul di sini</p>
                <a href="<?php echo site_url('home/menu'); ?>" class="btn-back">
                    Mulai Pesan
                </a>
            </div>
        <?php else: ?>
            
            <?php foreach ($order_history as $order): ?>
                <div class="order-history-card" onclick="viewOrderDetail(<?php echo $order['IdOrder']; ?>)">
                    <div class="order-header">
                        <span class="order-id">#Order-<?php echo str_pad($order['IdOrder'], 4, '0', STR_PAD_LEFT); ?></span>
                        <span class="order-status status-<?php echo strtolower(str_replace(' ', '', $order['Status'])); ?>">
                            <?php 
                            $status_icon = [
                                'Menunggu Konfirmasi' => '⏱️',
                                'Diproses' => '👨‍🍳',
                                'Selesai' => '✅',
                                'Dibatalkan' => '❌'
                            ];
                            echo $status_icon[$order['Status']] . ' ' . $order['Status']; 
                            ?>
                        </span>
                    </div>
                    
                    <div class="order-date">
                        📅 <?php echo date('d/m/Y H:i', strtotime($order['TanggalOrder'])); ?>
                    </div>
                    
                    <div class="order-items">
                        🍽️ <?php echo $order['total_items']; ?> item
                        <?php if (isset($order['payment_method']) && $order['payment_method']): ?>
                            • <?php 
                            $payment_icons = [
                                'QRIS' => '📱',
                                'COD' => '💵'
                            ];
                            echo $payment_icons[$order['payment_method']] . ' ' . $order['payment_method']; 
                            ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($order['Catatan']): ?>
                        <div class="order-items">
                            📝 <?php echo html_escape($order['Catatan']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="order-total">
                        <span class="total-label">Total Pembayaran</span>
                        <span class="total-amount">
                            Rp <?php echo number_format($order['TotalHarga'], 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="<?php echo site_url('home/menu'); ?>" class="btn-back">
                    Kembali ke Menu
                </a>
            </div>
            
        <?php endif; ?>
        
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        function viewOrderDetail(orderId) {
            window.location.href = '<?php echo site_url("home/order_detail/"); ?>' + orderId;
        }
    </script>
</body>
</html>