<!DOCTYPE html>
<html>
<head>
    <title>pajri</title>
    <style>
        table {
            border-collapse: collapse;
            text-align: center;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            width: 40px;
            height: 40px;
            font-weight: bold;
            font-size: 18px;
        }
        .header {
            background-color: #00FF00;  
        }
        .ganjil {
            background-color: yellow;
        }
        .genap {
            background-color: cyan;
        }
    </style>
</head>
<body>

<h2>Pertemuan 6</h2>

 
<h3>1 Bilangan Genap dari 1 sampai 10:</h3>
<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ,";
    }
}
?>
 

 
<h3>2 Tabel Perkalian 1 - 10:</h3>

<table>

    
    <tr>
        <th class="header">bilangan</th>
        <?php
            for ($i = 1; $i <= 10; $i++) {
                echo "<th class='header'>$i</th>";
            }
        ?>
    </tr>

    
    <?php
    for ($baris = 1; $baris <= 10; $baris++) {

        echo "<tr>";

       
        echo "<th class='header'>$baris</th>";

        
        for ($kolom = 1; $kolom <= 10; $kolom++) {
            $hasil = $baris * $kolom;

            
            if ($hasil % 2 == 0) {
                $warna = "genap";   
            } else {
                $warna = "ganjil";   
            }

            echo "<td class='$warna'>$hasil</td>";
        }

        echo "</tr>";
    }
    ?>

</table>

</body>
</html>