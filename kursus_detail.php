<?php
session_start();
include 'config.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$kursus = mysqli_query($conn,"SELECT * FROM kursus WHERE id='$id'");
$data = mysqli_fetch_assoc($kursus);

$materi = mysqli_query($conn,"
SELECT * FROM materi WHERE kursus_id='$id' ORDER BY id DESC
");

$kuis = mysqli_query($conn,"
SELECT * FROM kuis WHERE kursus_id='$id' ORDER BY id DESC
");

$totalMateri = mysqli_num_rows($materi);
$totalKuis = mysqli_num_rows($kuis);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $data['nama_kursus']; ?> - ClassTrack</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* GLOBAL */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f8fafc;
color:#0f172a;
}

/* SIDEBAR */
.sidebar{
position:fixed;
left:0;
top:0;
width:260px;
height:100vh;
background:white;
border-right:1px solid #e5e7eb;
padding:25px;
}

.logo{
font-size:22px;
font-weight:700;
color:#2563eb;
margin-bottom:30px;
}

.menu a{
display:block;
padding:12px;
border-radius:10px;
text-decoration:none;
color:#374151;
margin-bottom:5px;
transition:.2s;
font-weight:500;
}

.menu a:hover{
background:#f3f4f6;
color:#2563eb;
}

/* MAIN */
.main{
margin-left:260px;
padding:30px;
}

/* HERO */
.hero{
background:#0f172a;
color:white;
padding:35px;
border-radius:24px;
margin-bottom:25px;
}

.hero h1{
font-size:32px;
font-weight:700;
margin-bottom:10px;
}

.hero p{
opacity:.8;
font-size:14px;
}

/* STATS */
.stats-mini{
display:flex;
gap:10px;
margin-top:20px;
flex-wrap:wrap;
}

.mini-card{
background:rgba(255,255,255,.08);
padding:10px 15px;
border-radius:12px;
font-size:13px;
}

/* BUTTON */
.action{
margin-top:20px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

.btn{
background:white;
color:#0f172a;
padding:10px 15px;
border-radius:10px;
text-decoration:none;
font-size:13px;
font-weight:600;
transition:.2s;
}

.btn:hover{
background:#e5e7eb;
}

/* SECTION */
.section{
background:white;
border:1px solid #e5e7eb;
padding:25px;
border-radius:20px;
margin-bottom:20px;
}

.section h2{
margin-bottom:20px;
font-size:18px;
}

/* ITEM */
.item{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px;
border:1px solid #e5e7eb;
border-radius:14px;
margin-bottom:10px;
transition:.2s;
}

.item:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,.05);
}

.item-title{
font-weight:600;
}

.item-sub{
font-size:13px;
color:#64748b;
}

/* BUTTON ACTION */
.action-buttons{
display:flex;
gap:8px;
flex-wrap:wrap;
}

.open{
background:#2563eb;
color:white;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
font-size:12px;
}

.edit{
background:#f59e0b;
color:white;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
font-size:12px;
}

.delete{
background:#ef4444;
color:white;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
font-size:12px;
}

/* EMPTY */
.empty{
text-align:center;
color:#94a3b8;
padding:20px;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
ClassTrack
</div>

<div class="menu">
<a href="dashboard.php">Dashboard</a>
<a href="kursus.php">Courses</a>
<a href="tugas.php">Assignments</a>
<a href="nilai.php">Grades</a>
<a href="notifikasi.php">Notifications</a>
<a href="logout.php">Logout</a>
</div>

</div>

<!-- MAIN -->
<div class="main">

<!-- HERO -->
<div class="hero">

<h1>📘 <?= $data['nama_kursus']; ?></h1>

<p><?= $data['deskripsi']; ?></p>
<p>👨‍🏫 Instructor: <?= $data['pengajar']; ?></p>

<div class="stats-mini">

<div class="mini-card">
📚 <?= $totalMateri ?> Materi
</div>

<div class="mini-card">
📝 <?= $totalKuis ?> Kuis
</div>

<div class="mini-card">
📦 <?= $totalMateri + $totalKuis ?> Konten
</div>

</div>

<div class="action">

<a href="tambah_materi.php?id=<?= $id ?>" class="btn">+ Materi</a>
<a href="tambah_kuis.php?id=<?= $id ?>" class="btn">+ Kuis</a>
<a href="kursus.php" class="btn">← Back</a>

</div>

</div>

<!-- MATERI -->
<div class="section">

<h2>Materi Pembelajaran</h2>

<?php if(mysqli_num_rows($materi) > 0){ ?>
<?php while($m = mysqli_fetch_assoc($materi)) { ?>

<div class="item">

<div>
<div class="item-title">📄 <?= $m['judul']; ?></div>
<div class="item-sub">Learning Material</div>
</div>

<div class="action-buttons">

<a href="lihat_materi.php?id=<?= $m['id']; ?>" class="open">Open</a>
<a href="edit_materi.php?id=<?= $m['id']; ?>" class="edit">Edit</a>
<a href="hapus_materi.php?id=<?= $m['id']; ?>" class="delete" onclick="return confirm('Hapus?')">Delete</a>

</div>

</div>

<?php } ?>
<?php } else { ?>
<div class="empty">No materials available</div>
<?php } ?>

</div>

<!-- KUIS -->
<div class="section">

<h2>Quizzes</h2>

<?php if(mysqli_num_rows($kuis) > 0){ ?>
<?php while($q = mysqli_fetch_assoc($kuis)) { ?>

<div class="item">

<div>
<div class="item-title">📝 <?= $q['judul']; ?></div>
<div class="item-sub">Duration: <?= $q['durasi']; ?> minutes</div>
</div>

<div class="action-buttons">

<a href="kerjakan_kuis.php?id=<?= $q['id']; ?>" class="open">Start</a>
<a href="edit_kuis.php?id=<?= $q['id']; ?>" class="edit">Edit</a>
<a href="hapus_kuis.php?id=<?= $q['id']; ?>" class="delete" onclick="return confirm('Hapus?')">Delete</a>

</div>

</div>

<?php } ?>
<?php } else { ?>
<div class="empty">No quizzes available</div>
<?php } ?>

</div>

</div>

</body>
</html>