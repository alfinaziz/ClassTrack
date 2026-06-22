<?php
session_start();
include 'config.php';

$kuis_id = $_GET['id'];

$kuis = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT * FROM kuis
WHERE id='$kuis_id'
")
);

$soal = mysqli_query($conn,"
SELECT *
FROM soal
WHERE kuis_id='$kuis_id'
");

?>

<!DOCTYPE html>
<html>
<head>

<title><?= $kuis['judul']; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins,sans-serif;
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
margin-bottom:20px;
box-shadow:0 5px 20px rgba(0,0,0,.05);
}

h1{
margin-bottom:10px;
}

.quiz-info{
color:#64748b;
margin-bottom:20px;
}

.soal{
font-size:18px;
font-weight:600;
margin-bottom:20px;
}

.opsi{
margin-bottom:12px;
padding:12px;
border:1px solid #ddd;
border-radius:10px;
}

button{
background:#2563eb;
color:white;
border:none;
padding:14px 25px;
border-radius:10px;
cursor:pointer;
font-size:15px;
}

button:hover{
background:#1d4ed8;
}

</style>

</head>
<body>

<div class="container">

<div class="card">

<h1>
📝 <?= $kuis['judul']; ?>
</h1>

<div class="quiz-info">
Durasi : <?= $kuis['durasi']; ?> Menit
</div>

<form action="proses_kuis.php" method="POST">

<input
type="hidden"
name="kuis_id"
value="<?= $kuis_id ?>"
>

<?php

$no = 1;

while($s = mysqli_fetch_assoc($soal)){

?>

<div class="card">

<div class="soal">
<?= $no; ?>.
<?= $s['pertanyaan']; ?>
</div>

<label class="opsi">

<input
type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="A"
required>

A. <?= $s['opsi_a']; ?>

</label>

<label class="opsi">

<input
type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="B">

B. <?= $s['opsi_b']; ?>

</label>

<label class="opsi">

<input
type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="C">

C. <?= $s['opsi_c']; ?>

</label>

<label class="opsi">

<input
type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="D">

D. <?= $s['opsi_d']; ?>

</label>

</div>

<?php

$no++;

}

?>

<button type="submit">
Selesai Kuis
</button>

</form>

</div>

</div>

</body>
</html>