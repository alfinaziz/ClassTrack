<?php
session_start();
include 'config.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['id'];

/* POPUP DEADLINE TUGAS */
$popup = mysqli_query($conn,"
SELECT *
FROM tugas
WHERE deadline >= NOW()
ORDER BY deadline ASC
LIMIT 1
");

$showPopup = mysqli_num_rows($popup);

if($showPopup > 0){

    $popupData = mysqli_fetch_assoc($popup);

    $deadline = strtotime($popupData['deadline']);
    $now = time();

    $sisaHari = ceil(($deadline - $now)/86400);
}

/* NOTIFIKASI USER */
$notif = mysqli_query($conn,"
SELECT * FROM notifikasi
WHERE user_id='$uid'
ORDER BY id DESC
");

/* STATISTIK */
$total = mysqli_num_rows($notif);

$unread = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM notifikasi
WHERE user_id='$uid'
AND status='unread'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Notifikasi - ClassTrack</title>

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

/* HEADER */
.header{
    background:#0f172a;
    color:white;
    padding:45px 8%;
    border-radius:0 0 24px 24px;
}

.header h1{
    font-size:34px;
    font-weight:700;
    margin-bottom:8px;
}

.header p{
    opacity:.8;
}

/* CONTAINER */
.container{
    width:90%;
    margin:30px auto;
    max-width:1200px;
}

/* SUMMARY */
.summary{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:18px;
    border:1px solid #e5e7eb;
    transition:.2s;
    text-align:center;
}

.card:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

.card h3{
    color:#64748b;
    font-size:14px;
}

.card .value{
    font-size:32px;
    font-weight:700;
    color:#2563eb;
    margin-top:8px;
}

/* NOTIFICATION */
.notification{
    background:white;
    border-radius:18px;
    padding:18px 20px;
    margin-bottom:15px;
    border:1px solid #e5e7eb;
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:.2s;
}

.notification:hover{
    transform:translateY(-3px);
}

.notification-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.icon{
    width:50px;
    height:50px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.task{
    background:#fee2e2;
}

.notification h4{
    color:#0f172a;
    font-size:15px;
    margin-bottom:3px;
}

.notification p{
    color:#64748b;
    font-size:13px;
}

.time{
    font-size:12px;
    color:#94a3b8;
}

.back{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#2563eb;
    font-weight:600;
}

/* POPUP DEADLINE */

.popup{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(15,23,42,.6);
display:flex;
justify-content:center;
align-items:center;
z-index:9999;
backdrop-filter:blur(4px);
}

.popup-box{
background:white;
width:520px;
max-width:90%;
padding:30px;
border-radius:20px;
text-align:center;
box-shadow:0 20px 40px rgba(0,0,0,.15);
animation:muncul .3s ease;
}

.popup-box h2{
color:#ef4444;
margin-bottom:15px;
}

.popup-box h3{
font-size:22px;
margin-bottom:10px;
}

.popup-box p{
margin:10px 0;
color:#64748b;
}

.popup-box button{
background:#2563eb;
color:white;
border:none;
padding:12px 25px;
border-radius:10px;
cursor:pointer;
font-weight:600;
margin-top:15px;
}

.popup-box button:hover{
background:#1d4ed8;
}

@keyframes muncul{
from{
opacity:0;
transform:scale(.8);
}
to{
opacity:1;
transform:scale(1);
}
}

</style>
</head>

<body>

<?php if($showPopup > 0){ ?>

<div class="popup" id="popupDeadline">

<div class="popup-box">

<h2>📢 Pengingat Deadline Tugas</h2>

<h3><?= $popupData['judul']; ?></h3>

<p>
📚 <?= $popupData['mata_pelajaran']; ?>
</p>

<p>
<?= $popupData['deskripsi']; ?>
</p>

<p>
⏰ Deadline:
<strong>
<?= date('d F Y H:i', strtotime($popupData['deadline'])); ?>
</strong>
</p>

<p style="color:#f59e0b;font-weight:600;">
⏳ Sisa <?= $sisaHari ?> hari lagi
</p>

<button onclick="document.getElementById('popupDeadline').style.display='none'">
Saya Mengerti
</button>

</div>

</div>

<?php } ?>

<div class="header">
    <h1>🔔 Notifikasi</h1>
    <p>Pantau semua aktivitas dan pengingat tugas Anda</p>
</div>

<div class="container">

    <div class="summary">

        <div class="card">
            <h3>Total Notifikasi</h3>
            <div class="value"><?= $total ?></div>
        </div>

        <div class="card">
            <h3>Belum Dibaca</h3>
            <div class="value"><?= $unread ?></div>
        </div>

        <div class="card">
            <h3>Status Sistem</h3>
            <div class="value">Aktif</div>
        </div>

    </div>

    <?php while($row = mysqli_fetch_assoc($notif)) { ?>

    <div class="notification">

        <div class="notification-left">

            <div class="icon task">
                🔔
            </div>

            <div>
                <h4><?= $row['pesan']; ?></h4>
                <p>Sistem ClassTrack</p>
            </div>

        </div>

        <span class="time">
            <?= $row['created_at']; ?>
        </span>

    </div>

    <?php } ?>

    <a href="dashboard.php" class="back">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>