<!DOCTYPE html>
<html>
<head>
    <title>Deret Angka Kelipatan 5</title>
</head>
<body>
    <h2>Deret Angka Kelipatan 5 (dimulai dari 1, lalu dikurangi 1)</h2>
    <?php
        $angka = 1; // angka awal
        $jumlah = 10; // banyak angka dalam deret

        echo "<p>";
        for ($i = 1; $i <= $jumlah; $i++) {
            if ($i % 2 == 1) {
                // langkah ganjil → kalikan 5
                $angka *= 5;
            } else {
                // langkah genap → kurangi 1
                $angka -= 1;
            }

            echo $angka;
            if ($i < $jumlah) {
                echo ", ";
            }
        }
        echo "</p>";
    ?>
</body>
</html>