<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "datamahasiswa";

$conn = mysqLi_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Koneksi Gagal: " . mysqLi_connect_error());
}
echo "Koneksi Berhasil";
?>