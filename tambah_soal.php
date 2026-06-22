<?php

include 'config.php';

$kuis_id = $_GET['id'];

if(isset($_POST['simpan'])){

$pertanyaan = $_POST['pertanyaan'];
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];
$jawaban = $_POST['jawaban'];

mysqli_query($conn,"
INSERT INTO soal
(
kuis_id,
pertanyaan,
opsi_a,
opsi_b,
opsi_c,
opsi_d,
jawaban_benar
)
VALUES
(
'$kuis_id',
'$pertanyaan',
'$a',
'$b',
'$c',
'$d',
'$jawaban'
)
");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Soal</title>

<style>

body{
font-family:Poppins;
background:#f8fafc;
padding:40px;
}

.card{
background:white;
padding:30px;
border-radius:20px;
max-width:900px;
margin:auto;
}

input,
textarea,
select{
width:100%;
padding:12px;
margin-bottom:15px;
}

button{
background:#2563eb;
color:white;
padding:12px 20px;
border:none;
border-radius:10px;
}

</style>

</head>

<body>

<div class="card">

<h1>➕ Tambah Soal</h1>

<form method="POST">

<textarea
name="pertanyaan"
placeholder="Masukkan Pertanyaan"
required></textarea>

<input
type="text"
name="a"
placeholder="Pilihan A"
required>

<input
type="text"
name="b"
placeholder="Pilihan B"
required>

<input
type="text"
name="c"
placeholder="Pilihan C"
required>

<input
type="text"
name="d"
placeholder="Pilihan D"
required>

<select name="jawaban">

<option value="A">Jawaban A</option>
<option value="B">Jawaban B</option>
<option value="C">Jawaban C</option>
<option value="D">Jawaban D</option>

</select>

<button name="simpan">
Simpan Soal
</button>

</form>

</div>

</body>
</html>