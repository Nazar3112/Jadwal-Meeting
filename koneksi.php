<?php
date_default_timezone_set('Asia/Jakarta');
$conn = new mysqli("db", "root", "root", "db_booking");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);
$conn->query("SET time_zone = '+07:00'");
?>