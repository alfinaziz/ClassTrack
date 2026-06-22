<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

$totalKursus = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM kursus")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ClassTrack Ultra</title>

<!-- PREMIUM FONT -->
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
display:flex;
color:#0f172a;
background:
radial-gradient(circle at 10% 10%, rgba(99,102,241,0.25), transparent 40%),
radial-gradient(circle at 90% 20%, rgba(59,130,246,0.25), transparent 35%),
radial-gradient(circle at 50% 90%, rgba(34,197,94,0.18), transparent 40%),
#f8fafc;
-webkit-font-smoothing: antialiased;
}

/* ===== SIDEBAR ===== */
.sidebar{
width:270px;
height:100vh;
position:fixed;
left:0;
top:0;
padding:28px;
background:rgba(255,255,255,0.55);
backdrop-filter: blur(25px);
border-right:1px solid rgba(255,255,255,0.3);
}

/* LOGO */
.logo{
display:flex;
align-items:center;
gap:12px;
margin-bottom:40px;
font-weight:800;
font-size:20px;
}

.logo-box{
width:44px;
height:44px;
border-radius:14px;
background:linear-gradient(135deg,#6366f1,#22c55e,#3b82f6);
background-size:200% 200%;
animation:move 5s ease infinite;
overflow:hidden;
box-shadow:0 0 25px rgba(99,102,241,0.4);
}

.logo-box img{
width:100%;
height:100%;
object-fit:cover;
}

@keyframes move{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* MENU */
.menu a{
display:flex;
align-items:center;
gap:10px;
padding:12px 14px;
border-radius:12px;
text-decoration:none;
color:#334155;
font-weight:500;
margin-bottom:6px;
transition:0.25s;
position:relative;
overflow:hidden;
}

.menu a:hover{
background:linear-gradient(90deg,#6366f1,#3b82f6);
color:white;
transform:translateX(6px);
}

/* ===== MAIN ===== */
.main{
margin-left:270px;
padding:40px;
width:100%;
}

/* HEADER */
.header h1{
font-size:36px;
font-weight:800;
background:linear-gradient(90deg,#6366f1,#22c55e,#3b82f6,#a855f7);
background-size:300% auto;
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
animation:text 6s linear infinite;
}

@keyframes text{
0%{background-position:0% center;}
100%{background-position:300% center;}
}

.header p{
color:#64748b;
margin-top:5px;
}

/* SEARCH */
.search{
width:100%;
padding:16px 18px;
border-radius:14px;
border:1px solid rgba(148,163,184,0.25);
outline:none;
background:white;
box-shadow:0 8px 20px rgba(0,0,0,0.04);
margin:20px 0;
}

/* ===== CARDS ===== */
.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:18px;
}

.card{
background:rgba(255,255,255,0.6);
backdrop-filter: blur(20px);
border:1px solid rgba(255,255,255,0.4);
border-radius:20px;
padding:22px;
position:relative;
overflow:hidden;
transition:0.4s;
}

.card:hover{
transform:translateY(-10px) scale(1.03);
box-shadow:0 25px 60px rgba(0,0,0,0.12),
0 0 40px rgba(99,102,241,0.25);
}

/* SHINE */
.card::before,
.course::before,
.btn::before,
.action-btn::before{
content:"";
position:absolute;
top:0;
left:-120%;
width:60%;
height:100%;
background:linear-gradient(120deg,transparent,rgba(255,255,255,0.8),transparent);
transform:skewX(-25deg);
transition:0.7s;
}

.card:hover::before,
.course:hover::before,
.btn:hover::before,
.action-btn:hover::before{
left:140%;
}

/* TEXT */
.card h3{
font-size:13px;
color:#64748b;
}

.number{
font-size:34px;
font-weight:800;
margin-top:10px;
}

/* SECTION */
.section{
margin-top:25px;
background:rgba(255,255,255,0.6);
backdrop-filter: blur(20px);
border:1px solid rgba(255,255,255,0.4);
padding:25px;
border-radius:20px;
}

/* BUTTONS */
.actions{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.action-btn{
padding:10px 14px;
border-radius:14px;
background:linear-gradient(135deg,#6366f1,#3b82f6);
color:white;
text-decoration:none;
font-weight:500;
transition:0.3s;
position:relative;
overflow:hidden;
}

.action-btn:hover{
transform:scale(1.08);
box-shadow:0 0 25px rgba(99,102,241,0.5);
}

/* COURSE */
.course{
display:flex;
justify-content:space-between;
align-items:center;
padding:14px;
border-radius:14px;
background:white;
margin-bottom:10px;
transition:0.3s;
position:relative;
overflow:hidden;
}

.course:hover{
transform:scale(1.02);
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* BUTTON */
.btn{
padding:9px 14px;
border-radius:10px;
background:#0f172a;
color:white;
text-decoration:none;
font-size:13px;
transition:0.3s;
position:relative;
overflow:hidden;
}

.btn:hover{
background:#6366f1;
box-shadow:0 0 20px rgba(99,102,241,0.5);
}

/* ACTIVITY */
.activity{
padding:12px;
border-left:3px solid #6366f1;
margin-bottom:10px;
background:#f8fafc;
border-radius:10px;
font-size:13px;
}

/* RIPPLE */
.ripple{
position:absolute;
border-radius:50%;
background:rgba(255,255,255,0.7);
transform:scale(0);
animation:ripple 0.6s linear;
pointer-events:none;
}

@keyframes ripple{
to{
transform:scale(4);
opacity:0;
}
}

/* RESPONSIVE */
@media(max-width:900px){
.sidebar{
position:relative;
width:100%;
height:auto;
}

.main{
margin-left:0;
padding:20px;
}
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
    <div class="logo-box">
        <img src="logo.png" alt="logo">
    </div>
    <span>ClassTrack</span>
</div>

<div class="menu">
<a href="dashboard.php">🏠 Dashboard</a>
<a href="kursus.php">📚 Courses</a>
<a href="tugas.php">📝 Tasks</a>
<a href="nilai.php">📊 Grades</a>
<a href="notifikasi.php">🔔 Notifications</a>
<a href="profil.php">👤 Profile</a>
<a href="logout.php">🚪 Logout</a>
</div>

</div>

<!-- MAIN -->
<div class="main">

<div class="header">
<h1>Welcome back, <?= $_SESSION['nama']; ?> 👋</h1>
<p>Your dashboard is now ULTRA PREMIUM.</p>
</div>

<input class="search" placeholder="Search anything...">

<!-- STATS -->
<div class="cards">

<div class="card">
<h3>Total Courses</h3>
<div class="number"><?= $totalKursus ?></div>
</div>

<div class="card">
<h3>Assignments</h3>
<div class="number">5</div>
</div>

<div class="card">
<h3>Average Score</h3>
<div class="number">87</div>
</div>

<div class="card">
<h3>Notifications</h3>
<div class="number">3</div>
</div>

</div>

<!-- QUICK -->
<div class="section">
<h2>⚡ Quick Actions</h2>
<div class="actions">
<a href="kursus.php" class="action-btn">Courses</a>
<a href="tugas.php" class="action-btn">Assignments</a>
<a href="notifikasi.php" class="action-btn">Notifications</a>
</div>
</div>

<!-- COURSES -->
<div class="section">
<h2>📚 Recent Courses</h2>

<?php
$data = mysqli_query($conn,"SELECT * FROM kursus ORDER BY id DESC LIMIT 5");
while($row = mysqli_fetch_assoc($data)){
?>

<div class="course">
<div>
<h3><?= $row['nama_kursus']; ?></h3>
<p style="font-size:12px;color:#64748b;">Instructor: <?= $row['pengajar']; ?></p>
</div>

<a href="kursus_detail.php?id=<?= $row['id']; ?>" class="btn">Open</a>
</div>

<?php } ?>

</div>

<!-- ACTIVITY -->
<div class="section">
<h2>📈 Activity</h2>

<div class="activity">📖 New lesson published</div>
<div class="activity">📝 New assignment available</div>
<div class="activity">🏆 Grades updated</div>

</div>

</div>

<!-- RIPPLE SCRIPT -->
<script>
document.querySelectorAll('.card, .course, .btn, .action-btn, .menu a').forEach(el=>{
el.addEventListener('click', function(e){

let ripple = document.createElement('span');
ripple.classList.add('ripple');

let rect = this.getBoundingClientRect();
ripple.style.left = (e.clientX - rect.left) + 'px';
ripple.style.top = (e.clientY - rect.top) + 'px';

this.appendChild(ripple);

setTimeout(()=>ripple.remove(),600);
});
});
</script>

</body>
</html>