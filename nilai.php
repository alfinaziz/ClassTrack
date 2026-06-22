<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

$user_id = $_SESSION['id'];

$data = mysqli_query($conn,"
SELECT
hasil_kuis.*,
kuis.judul
FROM hasil_kuis
JOIN kuis
ON hasil_kuis.kuis_id = kuis.id
WHERE hasil_kuis.user_id='$user_id'
ORDER BY hasil_kuis.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nilai Saya - ClassTrack</title>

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
}

/* SIDEBAR */

.sidebar{
position:fixed;
left:0;
top:0;
width:280px;
height:100vh;
background:white;
border-right:1px solid #e5e7eb;
padding:25px;
}

.logo{
font-size:24px;
font-weight:700;
color:#2563eb;
margin-bottom:30px;
}

.menu a{
display:block;
padding:12px;
text-decoration:none;
color:#374151;
border-radius:10px;
margin-bottom:5px;
transition:.3s;
}

.menu a:hover{
background:#f3f4f6;
color:#2563eb;
}

/* MAIN */

.main{
margin-left:280px;
padding:35px;
}

.header{
background:#0f172a;
padding:30px;
border-radius:20px;
color:white;
margin-bottom:25px;
}

.header h1{
margin-bottom:10px;
}

/* TABLE */

.card{
background:white;
padding:25px;
border-radius:20px;
border:1px solid #e5e7eb;
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2563eb;
color:white;
padding:15px;
text-align:left;
}

td{
padding:15px;
border-bottom:1px solid #e5e7eb;
}

.score{
font-weight:bold;
font-size:18px;
color:#2563eb;
}

.lulus{
color:#16a34a;
font-weight:600;
}

.gagal{
color:#dc2626;
font-weight:600;
}

.empty{
text-align:center;
padding:40px;
color:#94a3b8;
}

/* RESPONSIVE */

@media(max-width:900px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
}

table{
font-size:14px;
}

}

</style>

</head>
<body>

<div class="sidebar">

<div class="logo">
📚 ClassTrack
</div>

<div class="menu">
<a href="dashboard.php">🏠 Beranda</a>
<a href="kursus.php">📚 Kursus</a>
<a href="tugas.php">📝 Tugas</a>
<a href="nilai.php">📊 Nilai</a>
<a href="notifikasi.php">🔔 Notifikasi</a>
<a href="profil.php">👤 Profil</a>
<a href="logout.php">🚪 Keluar</a>
</div>

</div>

<div class="main">

<div class="header">

<h1>📊 Nilai Saya</h1>

<p>
Pantau hasil kuis dan perkembangan belajar Anda.
</p>

</div>

<div class="card">

<?php if(mysqli_num_rows($data) > 0){ ?>

<table>

<tr>
<th>Nama Kuis</th>
<th>Nilai</th>
<th>Benar</th>
<th>Salah</th>
<th>Status</th>
<th>Tanggal</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td>
<?= $row['judul']; ?>
</td>

<td class="score">
<?= $row['nilai']; ?>
</td>

<td>
<?= $row['benar']; ?>
</td>

<td>
<?= $row['salah']; ?>
</td>

<td>

<?php if($row['nilai'] >= 75){ ?>

<span class="lulus">
✅ Tuntas
</span>

<?php } else { ?>

<span class="gagal">
🔄 Remedial
</span>

<?php } ?>

</td>

<td>
<?= date('d M Y', strtotime($row['tanggal'])); ?>
</td>

</tr>

<?php } ?>

</table>

<?php } else { ?>

<div class="empty">

<h2>📊 Belum Ada Nilai</h2>

<p>
Belum ada hasil kuis yang tersedia.
Silakan kerjakan kuis terlebih dahulu.
</p>

</div>

<?php } ?>

</div>

</div>

</body>
</html>