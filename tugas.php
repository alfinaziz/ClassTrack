<?php
session_start();
include 'config.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

/* AMBIL SEMUA TUGAS (AMAN, TANPA user_id) */
$tugas = mysqli_query($conn,"SELECT * FROM tugas ORDER BY id DESC");

if(!$tugas){
    die("Query Error: " . mysqli_error($conn));
}

$total = mysqli_num_rows($tugas);

/* HITUNG MANUAL (AMAN TANPA STATUS) */
$pending = 0;
$overdue = 0;

while($row = mysqli_fetch_assoc($tugas)){
    if($row['deadline'] < date('Y-m-d')){
        $overdue++;
    } else {
        $pending++;
    }
}

/* RESET POINTER */
mysqli_data_seek($tugas, 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Assignments - ClassTrack</title>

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
    max-width:1200px;
    margin:30px auto;
}

/* SUMMARY */
.summary{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card-summary{
    background:white;
    padding:25px;
    border-radius:18px;
    border:1px solid #e5e7eb;
    text-align:center;
}

.card-summary h3{
    color:#64748b;
    font-size:14px;
}

.card-summary .value{
    font-size:32px;
    font-weight:700;
    color:#2563eb;
    margin-top:8px;
}

/* TASK CARD */
.task-card{
    background:white;
    border-radius:18px;
    padding:22px;
    margin-bottom:20px;
    border:1px solid #e5e7eb;
}

.top{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
}

.subject{
    font-size:18px;
    font-weight:600;
}

.deadline{
    color:#ef4444;
    font-weight:600;
    font-size:13px;
}

.task-title{
    font-size:15px;
    margin-bottom:15px;
    color:#64748b;
}

.bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* STATUS */
.status{
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.belum{
    background:#fee2e2;
    color:#dc2626;
}

.proses{
    background:#fef3c7;
    color:#d97706;
}

/* BUTTON */
.btn{
    background:#0f172a;
    color:white;
    padding:10px 16px;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
}

/* BACK */
.back{
    display:inline-block;
    margin-top:20px;
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h1>Assignments</h1>
    <p>ClassTrack Task Management</p>
</div>

<div class="container">

    <!-- SUMMARY -->
    <div class="summary">

        <div class="card-summary">
            <h3>Total Tasks</h3>
            <div class="value"><?= $total ?></div>
        </div>

        <div class="card-summary">
            <h3>Pending</h3>
            <div class="value"><?= $pending ?></div>
        </div>

        <div class="card-summary">
            <h3>Overdue</h3>
            <div class="value"><?= $overdue ?></div>
        </div>

    </div>

    <!-- TASK LIST -->
    <?php while($row = mysqli_fetch_assoc($tugas)) { ?>

    <div class="task-card">

        <div class="top">
            <div class="subject"><?= $row['mata_pelajaran']; ?></div>
            <div class="deadline">📅 <?= $row['deadline']; ?></div>
        </div>

        <div class="task-title">
            <?= $row['deskripsi']; ?>
        </div>

        <div class="bottom">

            <?php
            if($row['deadline'] < date('Y-m-d')){
                $status = "proses";
                $label = "Overdue";
            } else {
                $status = "belum";
                $label = "Not Started";
            }
            ?>

            <span class="status <?= $status; ?>">
                <?= $label; ?>
            </span>

            <a href="detail_tugas.php?id=<?= $row['id']; ?>" class="btn">
                Open Task
            </a>

        </div>

    </div>

    <?php } ?>

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>