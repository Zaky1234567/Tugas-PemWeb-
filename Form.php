<!DOCTYPE html>
<html>
<head>
    <title>Form Biodata</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; text-align: center; }
        .box {
            background: white;
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
        }
        input, textarea, select {
            width: 90%;
            padding: 8px;
            margin: 8px;
        }
        button {
            padding: 10px;
            background: green;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="box">
<h2>Form Biodata</h2>

<form method="post" action="hasil.php">

<input type="text" name="nama" placeholder="Nama"><br>
<input type="text" name="nim" placeholder="NIM"><br>
<input type="email" name="email" placeholder="Email"><br>
<input type="text" name="telp" placeholder="Telepon"><br>

<textarea name="alamat" placeholder="Alamat"></textarea><br>

Jenis Kelamin:<br>
<input type="radio" name="jk" value="Laki-laki"> Laki-laki
<input type="radio" name="jk" value="Perempuan"> Perempuan<br>

Hobi:<br>
<input type="checkbox" name="hobi[]" value="Coding"> Coding
<input type="checkbox" name="hobi[]" value="Gaming"> Gaming
<input type="checkbox" name="hobi[]" value="Musik"> Musik<br>

<select name="jurusan">
<option>Informatika</option>
<option>Sistem Informasi</option>
</select><br><br>

<button type="submit">Kirim</button>

</form>
</div>

</body>
</html>