<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user has permission to edit (admin or own profile)
$can_edit = false;
$siswa = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if ($_SESSION['role'] == 'admin') {
        // Admin can edit any student
        $sql = "SELECT * FROM siswa WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $siswa = $result->fetch_assoc();
            $can_edit = true;
        }
        $stmt->close();
    } else {
        // Student can only edit their own profile
        $stmt = $conn->prepare("SELECT s.* FROM siswa s JOIN users u ON s.id = u.siswa_id WHERE u.id = ? AND s.id = ?");
        $stmt->bind_param("ii", $_SESSION['user_id'], $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $siswa = $result->fetch_assoc();
            $can_edit = true;
        }
        $stmt->close();
    }
}

if (!$can_edit) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin_dashboard.php" : "student_dashboard.php"));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - PSB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Edit Data Siswa</h1>
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <nav>
                <ul>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="student_dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="data_siswa.php" class="active">Data Siswa</a></li>
                </ul>
            </nav>
        </header>
        
        <main>
            <div class="form-container">
                <h2>Edit Data Siswa</h2>
                <form action="update_siswa.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap:</label>
                        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Kelamin:</label>
                        <div class="radio-group">
                            <input type="radio" id="laki" name="jk" value="Laki-laki" <?php echo ($siswa['jk'] == 'Laki-laki') ? 'checked' : ''; ?> required>
                            <label for="laki">Laki-laki</label>
                            
                            <input type="radio" id="perempuan" name="jk" value="Perempuan" <?php echo ($siswa['jk'] == 'Perempuan') ? 'checked' : ''; ?> required>
                            <label for="perempuan">Perempuan</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <textarea id="alamat" name="alamat" rows="4" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="asal_sekolah">Asal Sekolah:</label>
                        <input type="text" id="asal_sekolah" name="asal_sekolah" value="<?php echo htmlspecialchars($siswa['asal_sekolah']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($siswa['email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telepon">Telepon:</label>
                        <input type="tel" id="telepon" name="telepon" value="<?php echo htmlspecialchars($siswa['telepon']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn-login">Update Data</button>
                        <a href="<?php echo ($_SESSION['role'] == 'admin') ? 'admin_dashboard.php' : 'student_dashboard.php'; ?>" class="btn-cancel">Kembali</a>
                    </div>
                </form>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2025 - Sistem Penerimaan Siswa Baru</p>
        </footer>
    </div>
</body>
</html>