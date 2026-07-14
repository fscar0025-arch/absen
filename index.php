<?php 
    include "koneksi.php";
    $result = mysqli_query($koneksi, "SELECT * FROM tabel_absen");

    if(isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        mysqli_query($koneksi, "DELETE FROM tabel_absen where id='$id'");
        header("Location: index.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #919295;
            margin: 0;
            padding: 0;
        }

        /* judul */
        h1{
            text-align: center;
            padding: 20px;
            color: #bcbcbf;
            text-transform: capitalize;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
        }

        /* tombol tambah data */
        .tambah {
            display: inline-block;
            margin: 10px 20px;
            padding: 10px 15px;
            background: #434649;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }

        /* tabel */
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        table th {
            background: #333a42;
            color: white;
            padding: 12px;
        }   

        table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #f3f1f1;
        }

        table tr:hover {
            background: #f1f7ff;
        }

        /* link edit delete */
        a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        a[href*="edit"] {
            background: #3d2a82;
            color: white;
        }

        a[href*="index"] {
            background: #9e2e2e;
            color: white;
        }

        a:hover {
            opacity: 0.8;
        }

    </style>
</head>
<body>
    <h1>absen PKL chandra computer</h1>
    <button class="btn">
    <a href="tambah.php">TAMBAH DATA</a>
    <a href="rekap.php">REKAB ABENSI</a>
    </button>
    

    <table border="1">
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>keterangan</th>
            <th>waktu hadir</th>    
            <th>action</th>    
        </tr>
        <?php 
        $no = 1;
        while($data = mysqli_fetch_assoc($result)) {
       ?>
       <tr>
        <td><?php echo $no++ ?></td>
        <td><?php echo $data["nama"]?></td>
        <td><?php echo $data["keterangan"] ?></td>
        <td><?php echo $data["waktu_hadir"] ?></td>

        <td>
            <a href="edit.php?id=<?= $data["id"]?>">edit</a>
            <a href="index.php?hapus=<?= $data["id"]?>" onclick ="return confirm('yakin ingin dihapus?')">delete</a>
        </td>
       </tr>
       <?php
        } 
        ?>
    </table>
    
</body>
</html>