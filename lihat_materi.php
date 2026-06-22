<?php

include 'config.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM materi
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>
<head>

<title><?= $data['judul']; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
font-family:Poppins,sans-serif;
background:#f8fafc;
padding:40px;
}

.card{
max-width:1000px;
margin:auto;
background:white;
padding:40px;
border-radius:20px;
border:1px solid #e5e7eb;
}

h1{
margin-bottom:20px;
}

.content{
line-height:1.8;
white-space:pre-wrap;
}

</style>

</head>
<body>

<div class="card">

<h1>
📄 <?= $data['judul']; ?>
</h1>

<div class="content">
<?= nl2br($data['isi']); ?>
</div>

</div>

</body>
</html>