<?php
session_start();
include 'config.php';

$kursus_id = $_GET['id'];

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $durasi = $_POST['durasi'];

    mysqli_query($conn,"
        INSERT INTO kuis
        (kursus_id,judul,durasi)
        VALUES
        ('$kursus_id','$judul','$durasi')
    ");

    header("Location:kursus_detail.php?id=".$kursus_id);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Kuis</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
background:#f8fafc;
font-family:Poppins;
padding:40px;
}

.card{
background:white;
max-width:700px;
margin:auto;
padding:30px;
border-radius:20px;
}

input{
width:100%;
padding:15px;
margin-top:8px;
margin-bottom:20px;
border:1px solid #ddd;
border-radius:10px;
}

button{
background:#2563eb;
color:white;
padding:12px 25px;
border:none;
border-radius:10px;
cursor:pointer;
}

</style>

</head>
<body>

<div class="card">

<h1>📝 Tambah Kuis</h1>

<form method="POST">

<label>Judul Kuis</label>
<input type="text" name="judul" required>

<label>Durasi (Menit)</label>
<input type="number" name="durasi" value="30">

<button type="submit" name="simpan">
Simpan Kuis
</button>

</form>

</div>

</body>
</html>