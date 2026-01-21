<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cakyu Order - Mulai Pesan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <style>
        :root {
            --cakyu-orange: #FF5733; /* Warna Brand */
            --cakyu-dark: #333333;
        }
        body {
            background-color: #f8f9fa; /* Latar belakang abu-abu muda */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .session-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 400px;
        }
        .header-app {
            color: var(--cakyu-orange);
            font-weight: 700;
            margin-bottom: 5px;
        }
        .form-control:focus {
            border-color: var(--cakyu-orange);
            box-shadow: 0 0 0 0.2rem rgba(255, 87, 51, 0.25);
        }
        .btn-start {
            background-color: var(--cakyu-orange);
            border-color: var(--cakyu-orange);
            color: white;
            font-weight: bold;
            padding: 10px;
            transition: background-color 0.3s;
        }
        .btn-start:hover {
            background-color: #E64A19; /* Warna sedikit lebih gelap saat hover */
            border-color: #E64A19;
            color: white;
        }
    </style>
</head>
<body>
    
    <div class="session-card">
        <div class="text-center mb-4">
            <h1 class="header-app">Cakyu Order</h1>
            <p class="text-muted">Selamat Datang</p>
            <hr>
        </div>
        
        <p class="text-center mb-4">Mohon masukkan Nomor Meja dan Nama Anda untuk memulai pesanan.</p>

        <form action="<?php echo site_url('home/set_session'); ?>" method="post">
            
            <div class="form-group">
                <label for="nomor_meja" class="font-weight-bold">Nomor Meja</label>
                <input type="number" 
                       class="form-control form-control-lg" 
                       id="nomor_meja" 
                       name="nomor_meja" 
                       placeholder="Contoh: 7" 
                       required 
                       autofocus>
            </div>
            
            <div class="form-group mb-4">
                <label for="nama_pelanggan" class="font-weight-bold">Nama Pelanggan</label>
                <input type="text" 
                       class="form-control form-control-lg" 
                       id="nama_pelanggan" 
                       name="nama_pelanggan" 
                       placeholder="Masukkan Nama Anda" 
                       required>
            </div>
            
            <button type="submit" class="btn btn-start btn-lg btn-block">
                Mulai Pesan
            </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>