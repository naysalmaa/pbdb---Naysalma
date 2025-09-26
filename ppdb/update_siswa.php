<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_POST) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    
    // Check if user has permission to update (admin or own profile)
    $can_update = false;
    
    if ($_SESSION['role'] == 'admin') {
        // Admin can update any student
        $can_update = true;
    } else {
        // Student can only update their own profile
        $stmt = $conn->prepare("SELECT s.id FROM siswa s JOIN users u ON s.id = u.siswa_id WHERE u.id = ? AND s.id = ?");
        $stmt->bind_param("ii", $_SESSION['user_id'], $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $can_update = true;
        }
        $stmt->close();
    }
    
    if ($can_update) {
        $sql = "UPDATE siswa SET nama=?, jk=?, alamat=?, asal_sekolah=?, email=?, telepon=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $nama, $jk, $alamat, $asal_sekolah, $email, $telepon, $id);
        
        if ($stmt->execute()) {
            // If student updated their own profile, also update the user record
            if ($_SESSION['role'] == 'student') {
                $stmt2 = $conn->prepare("UPDATE users SET email=? WHERE siswa_id=?");
                $stmt2->bind_param("si", $email, $id);
                $stmt2->execute();
                $stmt2->close();
            }
            
            echo "<script>alert('Data berhasil diupdate!'); window.location='" . ($_SESSION['role'] == 'admin' ? 'admin_dashboard.php' : 'student_dashboard.php') . "';</script>";
        } else {
            echo "<script>alert('Gagal mengupdate data: " . $conn->error . "'); window.history.back();</script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Anda tidak memiliki izin untuk mengupdate data ini!'); window.location='" . ($_SESSION['role'] == 'admin' ? 'admin_dashboard.php' : 'student_dashboard.php') . "';</script>";
    }
} else {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin_dashboard.php" : "student_dashboard.php"));
}

$conn->close();
?>