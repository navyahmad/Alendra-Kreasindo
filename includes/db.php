<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "alendra_company";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi bantu untuk base_url agar pemanggilan link/aset tidak error
function base_url($path = "") {
    return "http://localhost/alendra_kreasindo/" . $path;
}
?>