<?php
include 'config/database.php';
session_start();

// Tutup akses jika belum login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil input dari URL dengan fallback kosong
$keyword = $_GET['q'] ?? '';

// Prepared statement untuk menutup SQL Injection
$stmt = $conn->prepare("SELECT * FROM patients WHERE name LIKE ?");
$searchParam = "%$keyword%";
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$result = $stmt->get_result();

echo "<h1>Hasil Pencarian Pasien:</h1>";

// Escape output untuk mencegah XSS
while($row = $result->fetch_assoc()) {
    $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
    $nik  = htmlspecialchars($row['nik'], ENT_QUOTES, 'UTF-8');
    echo "Nama: $name | NIK: $nik<br>";
}
?>