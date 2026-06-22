<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

$kursus_id = $_GET['id'];

if(isset($_POST['simpan'])){

    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $isi = mysqli_real_escape_string($conn,$_POST['isi']);

    mysqli_query($conn,"
        INSERT INTO materi
        (kursus_id, judul, isi)
        VALUES
        ('$kursus_id','$judul','$isi')
    ");

    header("Location: kursus_detail.php?id=".$kursus_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Materi</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f8fafc;
padding:40px;
}

.container{
max-width:900px;
margin:auto;
}

.card{
background:white;
padding:30px;
border-radius:20px;
border:1px solid #e5e7eb;
}

h1{
margin-bottom:25px;
color:#1e293b;
}

label{
display:block;
margin-bottom:8px;
font-weight:600;
color:#334155;
}

input,
textarea{
width:100%;
padding:14px;
border:1px solid #dbe2ea;
border-radius:12px;
margin-bottom:20px;
font-size:15px;
}

textarea{
height:300px;
resize:vertical;
}

.btn{
background:#2563eb;
color:white;
border:none;
padding:14px 25px;
border-radius:12px;
cursor:pointer;
font-size:15px;
font-weight:600;
}

.btn:hover{
background:#1d4ed8;
}

.back{
display:inline-block;
margin-left:10px;
text-decoration:none;
color:#64748b;
}

</style>

</head>
<body>

<div class="container">

<div class="card">

<h1>📄 Tambah Materi</h1>

<form method="POST">

<label>Judul Materi</label>
<input
type="text"
name="judul"
required
placeholder="Contoh: Pertemuan 1 - Pengenalan Multimedia">

<label>Isi Materi</label>
<textarea
name="isi"
required
placeholder="Tulis materi pembelajaran di sini..."></textarea>

<button type="submit" name="simpan" class="btn">
💾 Simpan Materi
</button>

<a href="kursus_detail.php?id=<?= $kursus_id ?>" class="back">
Kembali
</a>

</form>

</div>

</div>

</body>
</html>