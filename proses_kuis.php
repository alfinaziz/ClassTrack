<?php
session_start();
include 'config.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$kuis_id = $_POST['kuis_id'];

$jawaban_user = $_POST['jawaban'];

$benar = 0;
$salah = 0;

foreach($jawaban_user as $soal_id => $jawaban){

    $query = mysqli_query(
        $conn,
        "SELECT jawaban_benar
        FROM soal
        WHERE id='$soal_id'"
    );

    $data = mysqli_fetch_assoc($query);

    if($jawaban == $data['jawaban_benar']){
        $benar++;
    }else{
        $salah++;
    }
}

$total_soal = $benar + $salah;

if($total_soal > 0){
    $nilai = round(($benar / $total_soal) * 100);
}else{
    $nilai = 0;
}

mysqli_query(
    $conn,
    "INSERT INTO hasil_kuis
    (user_id, kuis_id, nilai, benar, salah)
    VALUES
    ('$user_id','$kuis_id','$nilai','$benar','$salah')"
);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hasil Kuis</title>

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
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
background:white;
padding:40px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
text-align:center;
width:500px;
}

.nilai{
font-size:70px;
font-weight:bold;
color:#2563eb;
margin:20px 0;
}

.info{
margin:10px 0;
font-size:18px;
}

.btn{
display:inline-block;
margin-top:20px;
background:#2563eb;
color:white;
padding:12px 25px;
text-decoration:none;
border-radius:10px;
}

.lulus{
color:#16a34a;
font-size:22px;
font-weight:600;
margin-top:10px;
}

.tidak{
color:#dc2626;
font-size:22px;
font-weight:600;
margin-top:10px;
}

</style>

</head>
<body>

<div class="card">

<h1>🎉 Kuis Selesai</h1>

<div class="nilai">
<?= $nilai ?>
</div>

<div class="info">
✅ Benar : <?= $benar ?>
</div>

<div class="info">
❌ Salah : <?= $salah ?>
</div>

<?php if($nilai >= 75){ ?>
<div class="lulus">
🏆 LULUS
</div>
<?php } else { ?>
<div class="tidak">
📚 BELAJAR LAGI
</div>
<?php } ?>

<a href="dashboard.php" class="btn">
Kembali ke Dashboard
</a>

</div>

</body>
</html>