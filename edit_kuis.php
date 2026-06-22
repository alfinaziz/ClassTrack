<?php

include 'config.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT * FROM kuis
WHERE id='$id'
")
);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $durasi = $_POST['durasi'];

    mysqli_query($conn,"
    UPDATE kuis SET
    judul='$judul',
    durasi='$durasi'
    WHERE id='$id'
    ");

    header("Location:kursus_detail.php?id=".$data['kursus_id']);
}
?>