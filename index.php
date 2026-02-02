<?php
//memulai session PHP
//session berguna untuk menyimpan data user setelah login
session_start(); 

//mengimpor file koneksi.php
//require_once untuk memasikan file hanya diload satu kali
require_once 'koneksi.php'; 

$error = ""; //menampung error


if ($_SERVER["REQUEST_METHOD"] == "POST") {
//mengambil username dan password dari form input
//mysqli_real_escape_string untuk membersihkan input dari karakter berbahaya
    $username = mysqli_real_escape_string ($koneksi, $_POST['username']); 
    $password = $_POST['password'];

//mencari user berdasarkan username
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
//mengikat parameter $username ke placeholder ?, "s" ini itu tipe data string
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
           //jika password yang diinput cocok dengan pass yang ada di database maka jalankan session yang digunakan untuk menyimpan data login
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            //redirect ke halaman dashboard
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { 
            background: linear-gradient(135deg, #F8F5F0 0%, #E8E5E0 100%);
            display: flex; 
            align-items: center; 
            height: 100vh; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card { 
            border-radius: 20px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: none;
            overflow: hidden;
        }
        
        /* Styling untuk icon */
        .icon-container {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .shop-icon {
            font-size: 4rem;
            color: #FACE68;
            background: linear-gradient(135deg, #FACE68 0%, #F5B840 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
            animation: bounce 2s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .card-title {
            color: #333;
            position: relative;
            padding-bottom: 15px;
        }
        
        .card-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #FACE68, #F5B840);
            border-radius: 2px;
        }
        
        .form-label {
            color: #555;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-control {
            border: 2px solid #E8E5E0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #FACE68;
            box-shadow: 0 0 0 0.2rem rgba(250, 206, 104, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #FACE68 0%, #F5B840 100%);
            border: none;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(250, 206, 104, 0.4);
        }
        
        .btn-login:hover {
            cursor: pointer;
            background: linear-gradient(135deg, #F5B840 0%, #FACE68 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(250, 206, 104, 0.6);
        }
        
        .alert-info {
            background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
            border: none;
            border-radius: 10px;
            color: #1976D2;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
            border: none;
            border-radius: 10px;
            color: #C62828;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
    </style>

</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 animate__animated animate__fadeInDown">
                <div class="card p-4">
                    <!-- Icon Container-->
                    <div class="icon-container">
                        <i class="bi bi-shop shop-icon"></i>
                    </div>
                    
                    <h3 class="text-center fw-bold mb-4 card-title">Login Toko Kue</h3>
                    
                    <!--Jika ada Error tampilkan alert merah-->
                    <?php if($error != ""): ?>
                        <div class="alert alert-danger py-2 text-center animate__animated animate__shakeX">
                            <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-person-fill me-2"></i>Username
                            </label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-lock-fill me-2"></i>Password
                            </label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" name="login" class="btn btn-login">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </div>
                    </form>
                    
                    <div class="alert alert-info mt-3 small">
                        <strong><i class="bi bi-info-circle me-2"></i>Info Login:</strong><br>
                        <i class="bi bi-shield-check me-2"></i>Admin : admin / admin123<br>
                        <i class="bi bi-person-circle me-2"></i>Pelanggan : pelanggan / pelanggan123
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>