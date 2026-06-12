<?php
define('ENCRYPTION_KEY', 'kunci-rahasia-256bit');

// Fungsi enkripsi NIK
function encrypt_nik($nik) {
    $iv = random_bytes(16);
    $ciphertext = openssl_encrypt($nik, 'aes-256-cbc', ENCRYPTION_KEY, 0, $iv);
    return base64_encode($iv . $ciphertext);
}

// Fungsi dekripsi NIK
function decrypt_nik($encrypted) {
    $data = base64_decode($encrypted);
    $iv = substr($data, 0, 16);
    $ciphertext = substr($data, 16);
    return openssl_decrypt($ciphertext, 'aes-256-cbc', ENCRYPTION_KEY, 0, $iv);
}
?>