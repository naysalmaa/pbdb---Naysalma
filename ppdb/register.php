<?php
session_start();
include 'config.php';

// Check if users table exists
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check->num_rows == 0) {
    header("Location: setup.php");
    exit();
}

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        header("Location: student_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - PSB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="register-header">
                <h1>Registrasi Akun</h1>
                <p>Silakan isi form di bawah ini untuk mendaftar</p>
            </div>
            <form action="proses_register.php" method="POST" class="register-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <div class="form-group">
                    <label for="role">Daftar sebagai</label>
                    <select id="role" name="role" required>
                        <option value="">Pilih peran</option>
                        <option value="student">Siswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn-register">Daftar</button>
                <div class="login-link">
                    <p>Sudah punya akun? <a href="login.php">Login sekarang</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>