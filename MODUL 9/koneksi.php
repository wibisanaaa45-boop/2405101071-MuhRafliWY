<?php
// Modul memakai mysql_connect(), yang sudah dihapus sejak PHP 7. Di sini dipakai mysqli.
// Sesuaikan username dan password jika MySQL Anda diberi password.
$koneksi = mysqli_connect("localhost", "root", "", "unipma");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
?>
