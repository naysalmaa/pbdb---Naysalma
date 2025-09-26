<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Get all students
$sql = "SELECT * FROM siswa ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PSB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Dashboard Admin</h1>
                <div class="user-info">
                    <span>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="data_siswa.php">Data Siswa</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="dashboard-content">
                <div class="welcome-section">
                    <h2>Selamat Datang di Dashboard Admin</h2>
                    <p>Di sini Anda dapat mengelola data siswa.</p>
                </div>

                <div class="admin-stats">
                    <div class="stat-card">
                        <h3>Total Siswa</h3>
                        <p class="stat-number">
                            <?php
                            $count_sql = "SELECT COUNT(*) as total FROM siswa";
                            $count_result = $conn->query($count_sql);
                            $count = $count_result->fetch_assoc();
                            echo $count['total'];
                            ?>
                        </p>
                    </div>
                </div>

                <div class="recent-students">
                    <h3>Daftar Siswa Terbaru</h3>
                    <?php if ($result->num_rows > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Asal Sekolah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['jk']); ?></td>
                                    <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                                    <td>
                                        <a href="edit_siswa.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="hapus_siswa.php?id=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="no-data">Belum ada data siswa.</p>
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