<?php

// CLASS (BONUS OOP)
class Suhu {
    function c_to_f($c) {
        return ($c * 9/5) + 32;
    }

    function f_to_c($f) {
        return ($f - 32) * 5/9;
    }

    function c_to_k($c) {
        return $c + 273.15;
    }
}

$hasil = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suhu = $_POST['suhu'];
    $jenis = $_POST['jenis'];

    if (!is_numeric($suhu)) {
        $error = "Input harus angka!";
    } else {
        $obj = new Suhu();

        if ($jenis == "c_f") {
            $hasil = $obj->c_to_f($suhu);
        } elseif ($jenis == "f_c") {
            $hasil = $obj->f_to_c($suhu);
        } elseif ($jenis == "c_k") {
            $hasil = $obj->c_to_k($suhu);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Konversi Suhu</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            text-align: center;
        }
        .box {
            background: white;
            padding: 25px;
            width: 320px;
            margin: 100px auto;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        input, select {
            width: 90%;
            padding: 10px;
            margin: 10px;
        }
        button {
            padding: 10px 20px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .hasil {
            margin-top: 15px;
            font-weight: bold;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="box">
<h2>Konversi Suhu</h2>

<form method="post">
    <input type="text" name="suhu" placeholder="Masukkan suhu">
    
    <select name="jenis">
        <option value="c_f">Celsius → Fahrenheit</option>
        <option value="f_c">Fahrenheit → Celsius</option>
        <option value="c_k">Celsius → Kelvin</option>
    </select>

    <button type="submit">Konversi</button>
</form>

<?php
if ($error) {
    echo "<p class='error'>$error</p>";
}
if ($hasil !== "") {
    echo "<p class='hasil'>Hasil: $hasil</p>";
}
?>

</div>

</body>
</html>