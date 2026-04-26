<?php
$conn = mysqli_connect("localhost", "root", "", "db_workshop");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>