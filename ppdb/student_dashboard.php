<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Get student data
$user_id = $_SESSION['user_id'];
$sql = "SELECT s.* FROM siswa s JOIN users u ON s.id = u.siswa_id WHERE u.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - PSB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Dashboard Siswa</h1>
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="student_dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="data_siswa.php">Data Siswa</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="dashboard-content">
                <div class="welcome-section">
                    <h2>Selamat Datang di Dashboard Siswa</h2>
                    <p>Di sini Anda dapat mengelola data pribadi Anda.</p>
                </div>

                <div class="student-info">
                    <h3>Informasi Pribadi</h3>
                    <?php if ($student): ?>
                        <div class="info-group">
                            <label>Nama:</label>
                            <span><?php echo htmlspecialchars($student['nama']); ?></span>
                        </div>
                        <div class="info-group">
                            <label>Jenis Kelamin:</label>
                            <span><?php echo htmlspecialchars($student['jk']); ?></span>
                        </div>
                        <div class="info-group">
                            <label>Alamat:</label>
                            <span><?php echo htmlspecialchars($student['alamat']); ?></span>
                        </div>
                        <div class="info-group">
                            <label>Asal Sekolah:</label>
                            <span><?php echo htmlspecialchars($student['asal_sekolah']); ?></span>
                        </div>
                        <div class="info-group">
                            <label>Email:</label>
                            <span><?php echo htmlspecialchars($student['email']); ?></span>
                        </div>
                        <div class="info-group">
                            <label>Telepon:</label>
                            <span><?php echo htmlspecialchars($student['telepon']); ?></span>
                        </div>
                        <a href="edit_siswa.php?id=<?php echo $student['id']; ?>" class="btn-edit">Edit Data</a>
                    <?php else: ?>
                        <p>Belum ada data siswa. Silakan tambahkan data terlebih dahulu.</p>
                        <a href="data_siswa.php" class="btn-add">Tambah Data</a>
                    <?php endif; ?>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2025 PPDB - Sistem Penerimaan Siswa Baru</p>
        </footer>
    </div>
</body>
</html>