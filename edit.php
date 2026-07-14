<?php 
    include "koneksi.php";
    $id = $_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query ($koneksi, "SELECT * FROM tabel_absen WHERE id='$id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #e9ecef;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 40px;
        color: #333;
        font-weight: 600;
    }

    /* kotak form edit */
    form {
        width: 380px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    }

    label {
        display: block;
        margin-top: 12px;
        margin-bottom: 6px;
        font-size: 14px;
        color: #444;
        font-weight: 600;
    }

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        background: #f8f9fa;
        transition: 0.2s;
    }

    input:focus {
        border-color: #adb5bd;
        background: white;
    }

    /* tombol simpan */
    button {
        width: 100%;
        margin-top: 18px;
        padding: 10px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        background: #5a6268;
    }
    
    select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    background: #f8f9fa;
    transition: 0.2s;
    }

    select:focus {
        border-color: #adb5bd;
        background: white;
    }
</style>
</head>
<body>
    <h1>edit siswa</h1>
    <form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $data['id']?>">

    <label>nama</label>
    <input type="text" name="nama" value="<?php echo $data['nama']?>"> <br>

    <label>Keterangan</label>
    <select name="keterangan">
        <option value="Hadir" <?= ($data['keterangan'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
        <option value="Izin" <?= ($data['keterangan'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
        <option value="Sakit" <?= ($data['keterangan'] == 'Sakit') ? 'selected' : ''; ?>>Sakit</option>
        <option value="Alpa" <?= ($data['keterangan'] == 'Alpa') ? 'selected' : ''; ?>>Alpa</option>
    </select>
    <br>

    <label>waktu_hadir</label>
    <input type="datetime-local" name="waktu_hadir" value="<?php echo $data['waktu_hadir']?>"> <br>

    <button type="submit">simpan</button> <br>

    </form>
    
</body>
</html>