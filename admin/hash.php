<?php
// Ganti 'admin123' dengan password yang kamu inginkan
$password_asli = 'Alendra@54321'; 
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

echo "Password Asli: " . $password_asli . "<br>";
echo "Hasil Hash (Copy kode di bawah ini): <br>";
echo "<b>" . $password_hash . "</b>";
?>