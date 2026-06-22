<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $youtube = $_POST['youtube'];
    $pengajar = $_SESSION['nama'];

    $thumbnail = "";
    $pdf = "";
    $video = "";

    if(!empty($_FILES['thumbnail']['name'])){

        $thumbnail = time().'_'.$_FILES['thumbnail']['name'];

        move_uploaded_file(
            $_FILES['thumbnail']['tmp_name'],
            "uploads/".$thumbnail
        );
    }

    if(!empty($_FILES['pdf']['name'])){

        $pdf = time().'_'.$_FILES['pdf']['name'];

        move_uploaded_file(
            $_FILES['pdf']['tmp_name'],
            "uploads/".$pdf
        );
    }

    if(!empty($_FILES['video']['name'])){

        $video = time().'_'.$_FILES['video']['name'];

        move_uploaded_file(
            $_FILES['video']['tmp_name'],
            "uploads/".$video
        );
    }

    mysqli_query($conn,"
    INSERT INTO kursus
    (
        nama_kursus,
        deskripsi,
        pengajar,
        thumbnail,
        pdf,
        video,
        youtube
    )
    VALUES
    (
        '$nama',
        '$deskripsi',
        '$pengajar',
        '$thumbnail',
        '$pdf',
        '$video',
        '$youtube'
    )
    ");

    header("Location: kursus.php");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Kursus - ClassTrack</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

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

.card{
background:white;
max-width:900px;
margin:auto;
padding:30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

h2{
color:#2563eb;
margin-bottom:25px;
}

label{
display:block;
margin-bottom:8px;
font-weight:600;
color:#374151;
}

input,
textarea{
width:100%;
padding:12px;
border:1px solid #d1d5db;
border-radius:10px;
margin-bottom:20px;
}

input[type=file]{
padding:10px;
}

button{
width:100%;
padding:14px;
background:#2563eb;
color:white;
border:none;
border-radius:10px;
cursor:pointer;
font-size:16px;
font-weight:600;
}

button:hover{
background:#1d4ed8;
}

.back{
display:inline-block;
margin-bottom:20px;
text-decoration:none;
color:#2563eb;
font-weight:600;
}

</style>

</head>
<body>

<div class="card">

<a href="kursus.php" class="back">
← Kembali ke Kursus
</a>

<h2>📚 Tambah Kursus Baru</h2>

<form method="POST" enctype="multipart/form-data">

<label>Nama Mata Pelajaran</label>
<input
type="text"
name="nama"
required
>

<label>Deskripsi Materi</label>

<textarea
name="deskripsi"
id="editor"
></textarea>

<label>Upload Cover Kursus</label>
<input
type="file"
name="thumbnail"
accept="image/*"
>

<label>Upload Modul PDF</label>
<input
type="file"
name="pdf"
accept=".pdf"
>

<label>Upload Video Pembelajaran</label>
<input
type="file"
name="video"
accept="video/*"
>

<label>Link YouTube</label>
<input
type="url"
name="youtube"
placeholder="https://youtube.com/..."
>

<button name="simpan">
💾 Simpan Kursus
</button>

</form>

</div>

<script>
ClassicEditor
.create(document.querySelector('#editor'))
.catch(error=>{
console.error(error);
});
</script>

</body>
</html>