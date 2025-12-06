<!DOCTYPE HTML>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silakan identifikasikan diri Anda! <br>
    <?php
        $namad = "Bejo";
        $namat = "Noto";
        $namab = "Negoro";
    ?>
    <br>Ini adalah kapal Federasi Planet USS Enterprise.<br>
    <?php
        print("Saya $namad,$namat,$namab,kapten kapal.</b>");
        
        echo $namad, $namat, $namab; 
        
        echo "<br>";
        echo "saya", $namad, $namat, $namab;

        echo '<br><br>'; 
        echo 'NIM: [A12.2022.06856]';
        echo '<br>';
        echo 'Nama: [Andreas Yudhanto]';
    ?>
</body>
</html>