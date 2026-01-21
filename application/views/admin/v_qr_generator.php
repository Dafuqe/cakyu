<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator QR Code Meja</title>
    <style>
        .alert-info {
            background: #e3f2fd;
            border: 1px solid #2196F3;
            color: #1565c0;
            padding: 15px;
            border-radius: 8px;
            margin: 20px;
        }
        .alert-warning {
            background: #fff3e0;
            border: 1px solid #ff9800;
            color: #e65100;
            padding: 15px;
            border-radius: 8px;
            margin: 20px;
        }
        .url-config {
            background: white;
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .url-config label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .url-config input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-save-url {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            font-weight: bold;
        }
        .qr-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .qr-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .qr-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .qr-card h4 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .qr-image {
            width: 200px;
            height: 200px;
            margin: 15px auto;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px;
            background: white;
        }
        .qr-url {
            font-size: 0.75rem;
            color: #666;
            word-break: break-all;
            margin: 10px 0;
            padding: 8px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .btn-download, .btn-print, .btn-test {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-download {
            background: #4CAF50;
            color: white;
        }
        .btn-download:hover {
            background: #45a049;
        }
        .btn-print {
            background: #2196F3;
            color: white;
        }
        .btn-print:hover {
            background: #0b7dda;
        }
        .btn-test {
            background: #FF9800;
            color: white;
        }
        .btn-test:hover {
            background: #F57C00;
        }
        .btn-print-all {
            background: #FF5733;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            margin: 20px;
            transition: all 0.3s;
        }
        .btn-print-all:hover {
            background: #E64A19;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255,87,51,0.3);
        }
        .header-section {
            background: linear-gradient(135deg, #2a2b2fff 0%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin: 20px;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-top: 10px;
        }
        .status-tersedia {
            background: #E8F5E9;
            color: #388E3C;
        }
        .status-terisi {
            background: #FFEBEE;
            color: #D32F2F;
        }
    </style>
</head>
<body>

<div class="header-section">
    <h1>Generator QR Code Meja</h1>
    <p>Generate dan cetak QR code untuk setiap meja restoran</p>
    <button onclick="window.open('<?php echo site_url('admin/print_qr'); ?>', '_blank')" class="btn-print-all">
        Cetak Semua QR Code
    </button>
</div>

<!-- Alert Panduan -->

<!-- URL Configuration -->
<div class="url-config">
    <label>Base URL Server:</label>
    <input type="text" 
           id="baseUrl" 
           value="<?php echo base_url(); ?>" 
           placeholder="http://192.168.1.100/cakyu_order">
    <button class="btn-save-url" onclick="updateAllQR()">Simpan & Generate QR</button>
</div>

<div class="qr-container" id="qrContainer">
    <?php foreach ($daftar_meja as $meja): 
        $nomor = $meja['nomor_meja'];
        // URL yang akan di-scan
        $qr_url = site_url('home/scan/' . $nomor);
        // API QR Server dengan size lebih besar untuk scanning yang lebih mudah
        $qr_image = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&margin=10&data=" . urlencode($qr_url);
    ?>
    
    <div class="qr-card" data-table="<?php echo $nomor; ?>">
        <h4>Meja <?php echo $nomor; ?></h4>
        
        <img src="<?php echo $qr_image; ?>" 
             class="qr-image" 
             alt="QR Code Meja <?php echo $nomor; ?>"
             id="qr-<?php echo $nomor; ?>"
             data-url="<?php echo $qr_url; ?>">
        
        <div class="qr-url" id="url-<?php echo $nomor; ?>">
            <?php echo $qr_url; ?>
        </div>
        
        <span class="status-badge status-<?php echo $meja['status']; ?>">
            <?php echo $meja['status'] == 'tersedia' ? '✅ Tersedia' : '🔴 Terisi'; ?>
        </span>
        
        <div class="btn-group">
            <button onclick="testQR(<?php echo $nomor; ?>)" 
                    class="btn-test" 
                    title="Test buka link">
                Test
            </button>
            
            <button onclick="downloadQR(<?php echo $nomor; ?>, '<?php echo $qr_image; ?>')" 
                    class="btn-download">
                Download
            </button>
            
            <button onclick="window.open('<?php echo site_url('admin/print_qr/'.$nomor); ?>', '_blank')" 
                    class="btn-print">
                Print
            </button>
        </div>
    </div>
    
    <?php endforeach; ?>
</div>

<script>
// Update semua QR code dengan base URL baru
function updateAllQR() {
    const baseUrl = document.getElementById('baseUrl').value.trim();
    
    if (!baseUrl) {
        alert('❌ URL tidak boleh kosong!');
        return;
    }
    
    // Validasi URL format
    if (!baseUrl.startsWith('http://') && !baseUrl.startsWith('https://')) {
        alert('❌ URL harus dimulai dengan http:// atau https://');
        return;
    }
    
    // Update setiap QR code
    document.querySelectorAll('.qr-card').forEach(card => {
        const tableNum = card.dataset.table;
        const newUrl = baseUrl + '/index.php/home/scan/' + tableNum;
        
        // Update QR image
        const qrImg = card.querySelector('.qr-image');
        const newQrSrc = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&margin=10&data=' + encodeURIComponent(newUrl);
        qrImg.src = newQrSrc;
        qrImg.dataset.url = newUrl;
        
        // Update URL display
        const urlDiv = card.querySelector('.qr-url');
        urlDiv.textContent = '📱 ' + newUrl;
    });
    
    alert('✅ Semua QR Code berhasil di-generate dengan URL baru!\n\nSilakan test scan dengan HP Anda.');
}

// Test QR dengan membuka link di tab baru
function testQR(nomorMeja) {
    const card = document.querySelector(`[data-table="${nomorMeja}"]`);
    const qrImg = card.querySelector('.qr-image');
    const url = qrImg.dataset.url;
    
    window.open(url, '_blank');
}

// Download QR code
function downloadQR(nomorMeja, imageUrl) {
    // Gunakan URL yang sudah di-update
    const card = document.querySelector(`[data-table="${nomorMeja}"]`);
    const qrImg = card.querySelector('.qr-image');
    const currentQrUrl = qrImg.src;
    
    const link = document.createElement('a');
    link.href = currentQrUrl;
    link.download = 'QR_Meja_' + nomorMeja + '.png';
    link.target = '_blank';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Detect IP address automatically (works on local network)
window.addEventListener('load', function() {
    // Ambil hostname dari current URL
    const currentHost = window.location.hostname;
    const currentPort = window.location.port;
    const currentProtocol = window.location.protocol;
    
    if (currentHost !== 'localhost' && currentHost !== '127.0.0.1') {
        // Jika sudah menggunakan IP/domain, update input
        let suggestedUrl = currentProtocol + '//' + currentHost;
        if (currentPort && currentPort !== '80' && currentPort !== '443') {
            suggestedUrl += ':' + currentPort;
        }
        suggestedUrl += '<?php echo str_replace(base_url(), "", base_url()); ?>';
        
        document.getElementById('baseUrl').value = suggestedUrl;
    }
});
</script>

</body>
</html>