<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Selamat Datang - Cakyu Order</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideUp 0.5s ease;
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
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #FF5733;
            font-size: 2.5rem;
            margin-bottom: 5px;
        }
        
        .logo p {
            color: #666;
            font-size: 1rem;
        }
        
        .table-info {
            background: linear-gradient(135deg, #FF5733 0%, #ff7961 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .table-info h2 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .table-info p {
            opacity: 0.9;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #333;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 1rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #FF5733;
            box-shadow: 0 0 0 3px rgba(255,87,51,0.1);
        }
        
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #FF5733 0%, #ff7961 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,87,51,0.3);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #66bb6a;
        }
        
        .icon {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }
            
            .logo h1 {
                font-size: 2rem;
            }
            
            .table-info h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo">
        <div class="icon">🍽️</div>
        <h1>Cakyu Order</h1>
        <p>Sistem Pemesanan Digital</p>
    </div>
    
    <div class="table-info">
        <h2>🪑 Meja <?php echo $nomor_meja; ?></h2>
        <p>Silakan masukkan nama Anda untuk mulai memesan</p>
    </div>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-error">
            ⚠️ <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            ✅ <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>
    
    <form action="<?php echo site_url('home/set_session'); ?>" method="post" id="sessionForm">
        <input type="hidden" name="nomor_meja" value="<?php echo $nomor_meja; ?>">
        
        <div class="form-group">
            <label for="nama_pelanggan">
                👤 Nama Anda:
            </label>
            <input type="text" 
                   id="nama_pelanggan" 
                   name="nama_pelanggan" 
                   placeholder="Masukkan nama Anda" 
                   required 
                   autofocus
                   autocomplete="name"
                   minlength="2">
        </div>
        
        <button type="submit" class="btn-submit" id="btnSubmit">
            🚀 Mulai Pesan
        </button>
    </form>
</div>

<script>
// Validasi form
document.getElementById('sessionForm').addEventListener('submit', function(e) {
    const nama = document.getElementById('nama_pelanggan').value.trim();
    const btn = document.getElementById('btnSubmit');
    
    if (nama.length < 2) {
        e.preventDefault();
        alert('❌ Nama harus minimal 2 karakter!');
        return false;
    }
    
    // Disable button untuk prevent double submit
    btn.disabled = true;
    btn.innerHTML = '⏳ Memproses...';
});

// Auto focus pada input nama
window.addEventListener('load', function() {
    document.getElementById('nama_pelanggan').focus();
});

// Prevent zoom on input focus (iOS)
document.addEventListener('touchstart', function() {}, {passive: true});
</script>

</body>
</html>