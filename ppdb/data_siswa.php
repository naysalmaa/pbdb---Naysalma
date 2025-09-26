<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// For students, check if they have a profile
if ($_SESSION['role'] == 'student') {
    // Check if student profile exists
    $stmt = $conn->prepare("SELECT s.* FROM siswa s JOIN users u ON s.id = u.siswa_id WHERE u.id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        // If student profile doesn't exist, show form to create one
        $show_form = true;
    } else {
        // If student profile exists, show their profile
        $student = $result->fetch_assoc();
        $show_form = false;
    }
} else {
    // For admin, show all students
    $sql = "SELECT * FROM siswa ORDER BY id DESC";
    $result = $conn->query($sql);
    $show_form = false;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PSB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Data Siswa</h1>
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
            <?php if ($_SESSION['role'] == 'student' && $show_form): ?>
                <h2>Lengkapi Data Siswa</h2>
                <div class="form-container">
                    <form action="proses_register.php" method="POST">
                        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <div class="radio-group">
                                <label><input type="radio" name="jk" value="Laki-laki" required> Laki-laki</label>
                                <label><input type="radio" name="jk" value="Perempuan" required> Perempuan</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="asal_sekolah">Asal Sekolah</label>
                            <input type="text" id="asal_sekolah" name="asal_sekolah" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="telepon">Telepon</label>
                            <input type="tel" id="telepon" name="telepon" required>
                        </div>
                        <button type="submit">Simpan Data</button>
                        <a href="student_dashboard.php" class="btn-cancel">Batal</a>
                    </form>
                </div>
            <?php elseif ($_SESSION['role'] == 'student'): ?>
                <h2>Profil Siswa</h2>
                <div class="student-info">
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
                </div>
            <?php else: ?>
                <h2>Data Siswa Terdaftar</h2>
                
                <?php if ($result->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>Asal Sekolah</th>
                                <th>Email</th>
                                <th>Telepon</th>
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
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                                <td>
                                    <a href="edit_siswa.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="hapus_siswa.php?id=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-data">Belum ada data siswa terdaftar.</p>
                <?php endif; ?>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>&copy; 2025 - Sistem Penerimaan Siswa Baru</p>
        </footer>
    </div>
</body>
</html>