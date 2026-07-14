<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
        }

        h1 {
            text-align: center;
            margin-top: 40px;
            color: #5c5f90;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
        }

        form {
            width: 350px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        background: white;
        }

        select:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 5px rgba(74,144,226,0.3);
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background: #4a90e2;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #357ab8;
        }

                .btn {
            display: inline-block;
            padding: 3px 8px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 15px;
            margin-bottom: 10px;
            
        }
    </style>
</head>
<body>  
    <h1>masukan nama siswa</h1>

    <form action="simpan.php" method="POST">
    <a class="btn" href="index.php">←Kembali</a>
    <label>nama</label>
    <input type="text" name="nama" placeholder="masukan nama" required> <br>

    <label>Keterangan</label>
    <select name="keterangan" required>
    <option value="">-- Pilih Status --</option>
    <option value="Hadir">Hadir</option>
    <option value="Izin">Izin</option>
    <option value="Sakit">Sakit</option>
    <option value="Alpa">Alpa</option>
    </select>
    <br>
    
    <label>waktu_hadir</label>
    <input type="datetime-local" name="waktu_hadir" required> <br>

    <button type="submit">simpan</button> <br>

    </form>
    
</body>
</html>