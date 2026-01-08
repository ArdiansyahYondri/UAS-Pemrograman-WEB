<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ardstudio";

// Create connection
$koneksi = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($koneksi->connect_error) {
    die("Koneksi Gagal: " . $koneksi->connect_error);
}
?>
