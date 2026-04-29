<?php

function tampil($label, $value) {
    return "<tr><td>$label</td><td>$value</td></tr>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jk'];
    $jurusan = $_POST['jurusan'];

    // LOOP HOBI
    $hobi = "";
    if (isset($_POST['hobi'])) {
        foreach ($_POST['hobi'] as $h) {
            $hobi .= $h . ", ";
        }
    }

    // VALIDASI
    if (!$nama || !$nim || !$email || !$telp || !$alamat || !$jk || !$jurusan) {
        echo "<p style='color:red; text-align:center;'>Semua field wajib diisi!</p>";
        echo "<div style='text-align:center;'><a href='form.php'>Kembali</a></div>";
        exit;
    }

} else {
    header("Location: form.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Biodata</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; text-align: center; }
        table {
            margin: auto;
            border-collapse: collapse;
            background: white;
        }
        td {
            padding: 10px;
            border: 1px solid black;
        }
        h2 { margin-top: 30px; }
    </style>
</head>
<body>

<h2>Data Biodata</h2>

<table>
<?php
echo tampil("Nama", $nama);
echo tampil("NIM", $nim);
echo tampil("Email", $email);
echo tampil("Telepon", $telp);
echo tampil("Alamat", $alamat);
echo tampil("Jenis Kelamin", $jk);
echo tampil("Jurusan", $jurusan);
echo tampil("Hobi", $hobi);
?>
</table>

<br>
<a href="form.php">Kembali ke Form</a>

</body>
</html>