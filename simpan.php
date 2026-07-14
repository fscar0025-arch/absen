<?php
    include "koneksi.php";

    
    $nama = $_POST["nama"];
    $keterangan = $_POST["keterangan"];
    $waktu_hadir = $_POST["waktu_hadir"];
 

    mysqli_query($koneksi, "INSERT INTO tabel_absen (nama, keterangan, waktu_hadir) VALUES ('$nama', '$keterangan', '$waktu_hadir')");

    header("Location: index.php");

?>