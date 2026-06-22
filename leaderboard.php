<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

$data = mysqli_query($conn,"
SELECT
users.nama,
AVG(hasil_kuis.nilai) as rata_rata,
COUNT(hasil_kuis.id) as total_kuis
FROM hasil_kuis
JOIN users
ON hasil_kuis.user_id = users.id
GROUP BY hasil_kuis.user_id
ORDER BY rata_rata DESC
LIMIT 20
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Leaderboard</title>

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
max-width:1000px;
margin:auto;
}

.header{
background:linear-gradient(135deg,#2563eb,#4f46e5);
padding:30px;
border-radius:20px;
color:white;
margin-bottom:25px;
}

.card{
background:white;
padding:25px;
border-radius:20px;
border:1px solid #e5e7eb;
}

.rank{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px;
border-bottom:1px solid #eee;
}

.rank:last-child{
border-bottom:none;
}

.badge{
font-size:25px;
font-weight:bold;
width:60px;
}

.name{
font-weight:600;
font-size:18px;
}

.score{
font-size:22px;
font-weight:bold;
color:#2563eb;
}

.gold{
color:#f59e0b;
}

.silver{
color:#94a3b8;
}

.bronze{
color:#b45309;
}

</style>

</head>
<body>

<div class="container">

<div class="header">

<h1>🏆 Leaderboard</h1>

<p>
Peringkat siswa terbaik Nexa Learn
</p>

</div>

<div class="card">

<?php

$rank = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<div class="rank">

<div style="display:flex;align-items:center;gap:20px;">

<div class="badge">

<?php

if($rank == 1){
echo "<span class='gold'>🥇</span>";
}
elseif($rank == 2){
echo "<span class='silver'>🥈</span>";
}
elseif($rank == 3){
echo "<span class='bronze'>🥉</span>";
}
else{
echo "#".$rank;
}

?>

</div>

<div>

<div class="name">
<?= $row['nama']; ?>
</div>

<div>
<?= $row['total_kuis']; ?> Kuis
</div>

</div>

</div>

<div class="score">

<?= round($row['rata_rata']); ?>

</div>

</div>

<?php

$rank++;

}

?>

</div>

</div>

</body>
</html>