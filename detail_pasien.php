<?php
include 'config/database.php';
include 'includes/security.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "<p>Pasien tidak ditemukan.</p>";
    exit;
}
// Escape output untuk menutup XSS
$name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
$diagnosis = htmlspecialchars($row['diagnosis'], ENT_QUOTES, 'UTF-8');

if (isset($row['nik_encrypted'])) {
    $nik = decrypt_nik($row['nik_encrypted']);
    $nik = str_repeat('*', 12) . substr($nik, -4);
} else {
    $nik = htmlspecialchars($row['nik'], ENT_QUOTES, 'UTF-8');
}
?>

<h1>Detail Rekam Medis</h1>
<p>Nama: <?php echo $name; ?></p>
<p>NIK: <?php echo $nik; ?></p>
<p>Diagnosis: <?php echo $diagnosis; ?></p>

<a href="dashboard.php">Kembali</a>