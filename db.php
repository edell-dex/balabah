<?php
$conn = mysqli_connect('localhost', 'user', 'password', 'database');
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
