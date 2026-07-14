<?php
    include "koneksi.php";

    $id = $_POST["id"];
    $nama = $_POST["nama"];
    $keterangan = $_POST["keterangan"];
    $waktu_hadir = $_POST["waktu_hadir"];
 

    mysqli_query($koneksi, "UPDATE tabel_absen SET nama='$nama', keterangan='$keterangan', waktu_hadir='$waktu_hadir' WHERE id='$id'");
    header("Location: index.php");

?>