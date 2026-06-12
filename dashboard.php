<?php
include 'config/database.php';
include 'includes/header.php';
session_start();

// Tambahkan proteksi session untuk menutup Broken Authentication
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil data pasien menggunakan prepared statement
$stmt = $conn->prepare("SELECT id, name FROM patients");
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Dashboard Dokter</h2>
<p>Selamat bekerja, Dokter!</p>

<h3>Daftar Pasien Terbaru:</h3>
<ul>
<?php
while($row = $result->fetch_assoc()) {
    // Escape output untuk mencegah XSS
    $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
    $id   = (int)$row['id']; // casting ke int untuk keamanan
    echo "<li>$name - <a href='detail_pasien.php?id=$id'>Lihat Detail</a></li>";
}
?>
</ul>

<?php include 'includes/footer.php'; ?>