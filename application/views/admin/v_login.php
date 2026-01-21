<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Cakyu Order</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* CSS yang konsisten dengan branding Cakyu */
        :root {
            --cakyu-orange: #FF5733; 
        }
        body {
            background-color: #f4f7f6; /* Latar belakang abu-abu muda */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-card {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 400px;
        }
        .header-app {
            color: var(--cakyu-orange);
            font-weight: 700;
            font-size: 2rem;
        }
        .btn-login {
            background-color: var(--cakyu-orange);
            border-color: var(--cakyu-orange);
            color: white;
            font-weight: bold;
            padding: 10px;
        }
        .btn-login:hover {
            background-color: #E64A19; 
            border-color: #E64A19;
            color: white;
        }
    </style>
</head>
<body>
    
    <div class="login-card">
        <div class="text-center mb-5">
            <h1 class="header-app">Cakyu Order</h1>
            <p class="text-muted">Area Administrator</p>
        </div>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo site_url('admin/login'); ?>" method="post">
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            
            <div class="form-group mb-4">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-login btn-block">
                MASUK
            </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>