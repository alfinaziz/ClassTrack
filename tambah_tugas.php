<?php
include 'config.php';
session_start();

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $mapel = $_POST['mapel'];
    $deadline = $_POST['deadline'];

    mysqli_query($conn,"INSERT INTO tugas 
    (judul,deskripsi,mata_pelajaran,deadline)
    VALUES
    ('$judul','$deskripsi','$mapel','$deadline')");

    $task_id = mysqli_insert_id($conn);

    // 🔔 AUTO NOTIFIKASI KE SEMUA USER
    $users = mysqli_query($conn,"SELECT id FROM users");

    while($u = mysqli_fetch_assoc($users)){
        $uid = $u['id'];

        mysqli_query($conn,"INSERT INTO notifikasi 
        (user_id,pesan)
        VALUES
        ('$uid','Tugas baru: $judul telah ditambahkan')");
    }

    header("Location: tugas.php");
}
?>

<form method="POST">
    <input type="text" name="judul" placeholder="Judul Tugas"><br>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
    <input type="text" name="mapel" placeholder="Mata Pelajaran"><br>
    <input type="date" name="deadline"><br>

    <button type="submit" name="simpan">Simpan Tugas</button>
</form>