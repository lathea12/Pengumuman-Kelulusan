<?php
$host = "localhost";
$user = "root";
$pass = ""; // Bawaan Laragon biasanya kosong/tanpa password   
$db = "db_kelulusan"; // Nama database lokal kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>