<!DOCTYPE HTML>
<html>
<head>
    <title>Belajar Operator</title>
</head>
<body>
    <?php
        $jual = 100000;
        $potongan = 0.1; // 10%
        
        $net = $jual - ($jual * $potongan);
        
        echo "Penjualan bersih = Rp $net,00";

        echo '<br><br>';
        echo 'NIM: [A12.2022.06856]';
        echo '<br>';
        echo 'Nama: [Andreas Yudhanto]';
    ?>
</body>
</html>