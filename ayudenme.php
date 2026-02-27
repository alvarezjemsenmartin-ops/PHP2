<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="porfavot.css">
    <title>Document</title>
</head>
<body>
    <h1>Calcule su imc bro, hermano, mae, wey, carnal, chaval, tío, parcero, mencho</h1>
    <form action="" method="POST">
        <p>Ponga su peso kg</p>
        <input type="number" name="pp">
        <p>Ponga su altura m</p>
        <input type="float" name="aa">
        <input type="submit" value="Calcular">
        <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $zo=$_POST["pp"];
        $za=$_POST["aa"];
        echo "Su IMC es ". round(($zo/($za*$za)), 2) ."<br>";
        }
    ?>
    </form>
    
</body>
</html>