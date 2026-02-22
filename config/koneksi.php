<?php
// config/koneksi.php
$host   = "localhost";
$user   = "root";       // sesuaikan
$pass   = "";           // sesuaikan
$dbname = "spk";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("<b>Koneksi Gagal:</b> " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>
