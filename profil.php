<?php
session_start();
include 'config.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

/* AMBIL DATA USER */
$user = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$data = mysqli_fetch_assoc($user);

/* UPDATE PROFIL */
if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $foto = $data['foto'];

    // upload foto jika ada
    if(!empty($_FILES['foto']['name'])){
        $fileName = time().'_'.$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'],"uploads/".$fileName);
        $foto = $fileName;
    }

    $update = mysqli_query($conn,"
        UPDATE users SET 
        nama='$nama',
        email='$email',
        status='$status',
        foto='$foto'
        WHERE id='$id'
    ");

    if(!$update){
        die("Gagal update: " . mysqli_error($conn));
    }

    // update session biar langsung berubah
    $_SESSION['nama'] = $nama;

    header("Location: profil.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil - ClassTrack</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:Poppins;
    background:#f8fafc;
}

.container{
    width:90%;
    max-width:500px;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    border:1px solid #e5e7eb;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #2563eb;
    margin-bottom:15px;
}

input,select{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:10px;
    border:1px solid #ddd;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-weight:600;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

.back{
    display:block;
    margin-top:15px;
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}
</style>

</head>
<body>

<div class="container">

<div class="card">

<h2>👤 Profil Saya</h2>

<!-- FOTO -->
<?php if(!empty($data['foto'])) { ?>
    <img src="uploads/<?= $data['foto']; ?>" class="avatar">
<?php } else { ?>
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="avatar">
<?php } ?>

<!-- FORM -->
<form method="POST" enctype="multipart/form-data">

<input type="text" name="nama" value="<?= $data['nama']; ?>" required>

<input type="email" name="email" value="<?= $data['email']; ?>" required>

<select name="status">
    <option value="siswa" <?= $data['status']=="siswa"?"selected":""; ?>>Siswa</option>
    <option value="guru" <?= $data['status']=="guru"?"selected":""; ?>>Guru</option>
    <option value="admin" <?= $data['status']=="admin"?"selected":""; ?>>Admin</option>
</select>

<input type="file" name="foto">

<button type="submit" name="update">Simpan Perubahan</button>

</form>

<a href="dashboard.php" class="back">← Kembali</a>

</div>

</div>

</body>
</html>