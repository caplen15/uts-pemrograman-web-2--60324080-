<?php
require_once 'config/database.php';

// VALIDASI ID
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: index.php?error=ID tidak valid");
    exit;
}

// CEK DATA ADA / TIDAK
$stmt = $conn->prepare("SELECT id_kategori FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php?error=Data tidak ditemukan");
    exit;
}

// PROSES DELETE
$stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        header("Location: index.php?success=Data berhasil dihapus");
    } else {
        header("Location: index.php?error=Data gagal dihapus");
    }

} else {
    header("Location: index.php?error=Terjadi kesalahan");
}

exit;
?>