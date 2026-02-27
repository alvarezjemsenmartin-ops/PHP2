<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ya.css">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <h1>COMPATIBILIDAD DE NOMBRES</h1>
        <p>Ingrese su frasesota toda bonita toda pechocha toda mencho</p>
        <input type="text" name="n1">
        <input type="submit" value="DELE">
    </form>
</body>
<?php
 if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $n1=$_POST['n1'];
    $porcen=random_int(0,30);

    $lon=str_word_count($n1);

    $porcen=$porcen+$lon;

    if (str_contains($lon, 'lindo')||str_contains($lon, 'bonito')||str_contains($lon, 'cosita')||str_contains($lon, 'awwww')||str_contains($lon, 'aló')||str_contains($lon, 'hotel')||str_contains($lon, 'transilvania')||str_contains($lon, 'amor')){
        $porcen= $porcen+15;
    }

    $porcen1=random_int(0,30);

    $lon1=str_word_count($n1);

    $porcen1=$porcen1+$lon1;

    if (str_contains($lon1, 'six')||str_contains($lon, 'seven')||str_contains($lon, 'seis')||str_contains($lon, 'siete')||str_contains($lon, 'tung')||str_contains($lon, 'sahur')||str_contains($lon, 'diente')||str_contains($lon, 'vv')||str_contains($lon, 'Jemsen')||str_contains($lon, 'pero')||str_contains($lon, 'bien')||str_contains($lon, 'escrito')||str_contains($lon, 'Dulce')||str_contains($lon, 'pilates')){
        $porcen1= $porcen1+15;
    }

    $porcen2=random_int(0,30);

    $lon2=str_word_count($n1);

    $porcen2=$porcen2+$lon2;

    if (str_contains($lon2, 'ojitos')||str_contains($lon, 'void')||str_contains($lon, 'pantera')||str_contains($lon, ':v')||str_contains($lon, 'ay')||str_contains($lon, 'trans')||str_contains($lon, 'xd')||str_contains($lon, 'salud')||str_contains($lon, 'no')||str_contains($lon, 'por')||str_contains($lon, 'eso')||str_contains($lon, 'las')||str_contains($lon, 'foid')||str_contains($lon, 'pollo')||str_contains($lon, 'burger')){
        $porcen2= $porcen2+15;
    }

    echo 'CURSI: '.$porcen.'% ';
    echo 'CRINGE: '.$porcen1.'% ';
    echo 'RANDOM: '.$porcen2.'%';
    }
?>
</html>