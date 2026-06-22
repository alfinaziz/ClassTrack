<?php
include 'config.php';

$nama = "Admin ClassTrack";
$email = "admin@classtrack.com";
$password = password_hash("12345", PASSWORD_DEFAULT);
$role = "admin";

mysqli_query($conn,"INSERT INTO users (nama,email,password,role)
VALUES ('$nama','$email','$password','$role')");

echo "Admin berhasil dibuat!";
?>