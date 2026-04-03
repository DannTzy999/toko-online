<?php
$conn = new mysqli("localhost", "bossdanzz", "123456", "toko_online");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>