<?php
include 'config/database.php';
include 'includes/security.php';

$name = "Joko Santoso";
$nik_plain = "3515010303030003";
$diagnosis = "Demam Ringan";

$nik_encrypted = encrypt_nik($nik_plain);

$stmt = $conn->prepare("INSERT INTO patients (name, diagnosis, nik_encrypted) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $diagnosis, $nik_encrypted);
$stmt->execute();

echo "Pasien baru berhasil dibuat dengan NIK terenkripsi!";