<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Absensi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #8896a3ff;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            padding: 20px;
            color: #333;
        }

        .container {
            width: 90%;
            margin: auto;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #dee2e6;
            padding: 10px;
            color: #333;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #f1f1f1;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .hadir {
    background: #28a745;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 13px;
}

.izin {
    background: #007bff;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 13px;
}

.sakit {
    background: #ffc107;
    color: black;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 13px;
}

.alpa {
    background: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 13px;



    
}
    </style>
</head>

<body>

<h1>Absensi Siswa</h1>

<div class="container">

<a class="btn" href="index.php">←Kembali</a>


<!-- REKAP PER SISWA -->
<div class="card">
    <h3>Absen Siswa Hari Ini</h3>

    <table>
        <tr>
            <th>Nama</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpa</th>
        </tr>
        

        <?php
        $q2 = mysqli_query($koneksi, "
            SELECT
            nama,
            SUM(keterangan='Hadir') AS hadir,
            SUM(keterangan='Izin') AS izin,
            SUM(keterangan='Sakit') AS sakit,
            SUM(keterangan='Alpa') AS alpa
            FROM tabel_absen
            GROUP BY nama
            ");

        while($row = mysqli_fetch_assoc($q2)) {
        ?>
        <tr>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['hadir']; ?></td>
            <td><?= $row['izin']; ?></td>
            <td><?= $row['sakit']; ?></td>
            <td><?= $row['alpa']; ?></td>
        </tr>
        <?php } ?>

    </table>
</div>

<!-- REKAP HARI INI -->
<div class="card">
    <h3>Absensi Hari Ini</h3>

    <table>
        <tr>
            <th>Nama</th>
            <th>Keterangan</th>
            <th>Waktu</th>
        </tr>

        <?php
        $today = mysqli_query($koneksi, "
            SELECT * FROM  tabel_absen
            WHERE DATE(waktu_hadir) = CURDATE()
        ");

        while($row = mysqli_fetch_assoc($today)) {
        ?>
        <tr>
            <td><?= $row['nama']; ?></td>
            <td>
        <?php
        if($row['keterangan'] == "Hadir"){
            echo "<span class='hadir'>Hadir</span>";
        }elseif($row['keterangan'] == "Izin"){
            echo "<span class='izin'>Izin</span>";
        }elseif($row['keterangan'] == "Sakit"){
            echo "<span class='sakit'>Sakit</span>";
        }elseif($row['keterangan'] == "Alpa"){
            echo "<span class='alpa'>Alpa</span>";
        }
        ?>
        </td>
            <td><?= $row['waktu_hadir']; ?></td>
        </tr>
        <?php } ?>

    </table>
</div>

</div>

</body>
</html>