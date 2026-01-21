<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe9f2; /* pink soft background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calc-box {
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 0 15px rgba(255, 147, 188, 0.3);
            border: 1px solid #ffd3e4;
        }
        h3 {
            text-align: center;
            color: #ff74a6;
            margin-bottom: 25px;
        }
        .calc-box input, .calc-box button {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 8px;
            border: 1px solid #ffccd9;
            outline: none;
            font-size: 15px;
        }
        .calc-box input {
            background: #fff7fa;
        }
        button {
            cursor: pointer;
            background: #ff9ac2;
            color: white;
            border: none;
            font-size: 20px;
            transition: 0.2s;
        }
        button:hover {
            background: #ff7aaa;
        }
        #hasil {
            background: #ffe6ef;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="calc-box">
    <h3>Kalkulator Sederhana</h3>

    <input type="number" id="angka1" placeholder="Angka pertama">
    <input type="number" id="angka2" placeholder="Angka kedua">

    <button onclick="hitung('+')">➕ Tambah</button>
    <button onclick="hitung('-')">➖ Kurang</button>
    <button onclick="hitung('*')">✖ Kali</button>
    <button onclick="hitung('/')">➗ Bagi</button>
    <button onclick="hitung('%')">％ Modulus</button>

    <input type="text" id="hasil" placeholder="Hasil" readonly>
</div>

<script>
    function hitung(operator) {
        let angka1 = parseFloat(document.getElementById("angka1").value);
        let angka2 = parseFloat(document.getElementById("angka2").value);
        let hasil = 0;

        if (operator === "+") hasil = angka1 + angka2;
        if (operator === "-") hasil = angka1 - angka2;
        if (operator === "*") hasil = angka1 * angka2;
        if (operator === "/") hasil = angka1 / angka2;
        if ($b == 0) {
                    echo "Error: Modulus dengan nol tidak diperbolehkan";
                } else {
                    echo "Hasil: " . ($a % $b);
                }

        document.getElementById("hasil").value = hasil;
    }
</script>

</body>
</html>
