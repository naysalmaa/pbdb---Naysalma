<?php
session_start();
include 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // First, get the user ID associated with this student (if any)
    $stmt = $conn->prepare("SELECT u.id FROM users u WHERE u.siswa_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Delete the student record (this will cascade delete the user due to foreign key constraint)
    $sql = "DELETE FROM siswa WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . $conn->error . "'); window.location='admin_dashboard.php';</script>";
    }
    
    $stmt->close();
} else {
    header("Location: admin_dashboard.php");
}

$conn->close();
?>