<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Courses - ClassTrack</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
background:
radial-gradient(circle at 10% 10%, rgba(99,102,241,0.18), transparent 40%),
radial-gradient(circle at 90% 20%, rgba(59,130,246,0.18), transparent 35%),
#f8fafc;
color:#0f172a;
}

/* ===== HEADER ===== */
.header{
background:rgba(15,23,42,0.95);
backdrop-filter: blur(20px);
color:white;
padding:55px 40px;
border-radius:0 0 30px 30px;
position:relative;
overflow:hidden;
}

.header h1{
font-size:38px;
font-weight:800;
background:linear-gradient(90deg,#6366f1,#22c55e,#3b82f6,#a855f7);
background-size:300% auto;
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
animation:flow 6s linear infinite;
}

@keyframes flow{
0%{background-position:0% center;}
100%{background-position:300% center;}
}

.header p{
opacity:.8;
margin-top:8px;
}

/* ===== CONTAINER ===== */
.container{
width:92%;
margin:40px auto;
}

/* TOP */
.top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
flex-wrap:wrap;
gap:15px;
}

.top h2{
font-size:20px;
font-weight:700;
}

/* BUTTON */
.btn-tambah{
background:linear-gradient(135deg,#6366f1,#3b82f6);
color:white;
padding:12px 18px;
text-decoration:none;
border-radius:14px;
font-weight:600;
transition:0.3s;
position:relative;
overflow:hidden;
}

.btn-tambah:hover{
transform:scale(1.05);
box-shadow:0 0 25px rgba(99,102,241,0.4);
}

/* ===== GRID ===== */
.course-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:20px;
}

/* ===== CARD PREMIUM ===== */
.course-card{
background:rgba(255,255,255,0.7);
backdrop-filter: blur(20px);
border:1px solid rgba(255,255,255,0.4);
border-radius:22px;
overflow:hidden;
transition:0.4s;
position:relative;
}

.course-card:hover{
transform:translateY(-10px) scale(1.02);
box-shadow:0 25px 60px rgba(0,0,0,0.12),
0 0 40px rgba(99,102,241,0.2);
}

/* SHINE EFFECT */
.course-card::before{
content:"";
position:absolute;
top:0;
left:-120%;
width:60%;
height:100%;
background:linear-gradient(120deg,transparent,rgba(255,255,255,0.7),transparent);
transform:skewX(-25deg);
transition:0.7s;
}

.course-card:hover::before{
left:140%;
}

/* BANNER */
.banner{
height:150px;
background:linear-gradient(135deg,#0f172a,#1e293b);
display:flex;
justify-content:center;
align-items:center;
font-size:50px;
color:white;
}

/* CONTENT */
.content{
padding:20px;
}

.content h3{
font-size:18px;
font-weight:700;
margin-bottom:8px;
}

.content p{
font-size:13px;
color:#64748b;
margin-bottom:10px;
line-height:1.4;
}

/* BUTTON INSIDE CARD */
.btn{
display:block;
text-align:center;
padding:12px;
border-radius:12px;
background:#0f172a;
color:white;
text-decoration:none;
font-weight:600;
transition:0.3s;
position:relative;
overflow:hidden;
}

.btn:hover{
background:#6366f1;
box-shadow:0 0 20px rgba(99,102,241,0.5);
transform:scale(1.03);
}

/* ===== EMPTY STATE ===== */
.empty{
background:rgba(255,255,255,0.7);
backdrop-filter: blur(20px);
padding:70px;
text-align:center;
border-radius:22px;
border:2px dashed rgba(148,163,184,0.4);
grid-column:1/-1;
}

.empty h2{
font-size:22px;
margin-bottom:10px;
}

.empty p{
color:#64748b;
margin-bottom:20px;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
.header{
padding:40px 20px;
}

.top{
flex-direction:column;
align-items:flex-start;
}
}

</style>

</head>
<body>

<!-- HEADER -->
<div class="header">
<h1>Courses</h1>
<p>Manage and continue your learning journey in ClassTrack Pro</p>
</div>

<!-- CONTENT -->
<div class="container">

<div class="top">
<h2>Active Courses</h2>

<a href="tambah_kursus.php" class="btn-tambah">➕ Add Course</a>
</div>

<div class="course-grid">

<?php

$data = mysqli_query($conn,"SELECT * FROM kursus ORDER BY id DESC");

if(mysqli_num_rows($data) > 0){

while($row = mysqli_fetch_assoc($data)){
?>

<div class="course-card">

<div class="banner">📚</div>

<div class="content">

<h3><?= $row['nama_kursus']; ?></h3>

<p><?= $row['deskripsi']; ?></p>

<p><b>Instructor:</b> <?= $row['pengajar']; ?></p>

<a href="kursus_detail.php?id=<?= $row['id']; ?>" class="btn">Open Course</a>

</div>

</div>

<?php } } else { ?>

<div class="empty">
<h2>No Courses Yet</h2>
<p>Create your first course to start learning journey</p>
<a href="tambah_kursus.php" class="btn-tambah">➕ Create Course</a>
</div>

<?php } ?>

</div>

</div>

</body>
</html>