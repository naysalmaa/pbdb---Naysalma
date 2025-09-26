<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle student profile creation
    if (isset($_POST['user_id']) && isset($_POST['nama'])) {
        $user_id = $_POST['user_id'];
        $nama = $_POST['nama'];
        $jk = $_POST['jk'];
        $alamat = $_POST['alamat'];
        $asal_sekolah = $_POST['asal_sekolah'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];
        
        // Insert student data
        $stmt = $conn->prepare("INSERT INTO siswa (nama, jk, alamat, asal_sekolah, email, telepon) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nama, $jk, $alamat, $asal_sekolah, $email, $telepon);
        
        if ($stmt->execute()) {
            $siswa_id = $stmt->insert_id;
            
            // Update user record with siswa_id
            $stmt2 = $conn->prepare("UPDATE users SET siswa_id = ? WHERE id = ?");
            $stmt2->bind_param("ii", $siswa_id, $user_id);
            $stmt2->execute();
            $stmt2->close();
            
            // Update session
            $_SESSION['siswa_id'] = $siswa_id;
            
            echo "<script>alert('Data siswa berhasil disimpan!'); window.location='student_dashboard.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data siswa: " . $conn->error . "'); window.history.back();</script>";
        }
        
        $stmt->close();
        exit();
    }
    
    // Handle user registration
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username atau email sudah digunakan!";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user into database
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                // If student, redirect to data siswa page to complete profile
                if ($role == 'student') {
                    // Get the user ID
                    $user_id = $stmt->insert_id;
                    
                    // Set session for the new user
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = $role;
                    
                    // Redirect to data siswa page to complete profile
                    header("Location: data_siswa.php");
                    exit();
                } else {
                    // For admin, redirect to login page
                    $success = "Registrasi berhasil! Silakan login.";
                }
            } else {
                $error = "Registrasi gagal. Silakan coba lagi.";
            }
        }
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
            
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="success-message">
                    <p><?php echo $success; ?></p>
                </div>
            <?php endif; ?>
            
            <form action="proses_register.php" method="POST" class="register-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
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
                        <option value="student" <?php echo (isset($_POST['role']) && $_POST['role'] == 'student') ? 'selected' : ''; ?>>Siswa</option>
                        <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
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