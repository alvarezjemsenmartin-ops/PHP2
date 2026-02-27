<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dos.css">
    <title>Document</title>
</head>
<body>
    <h1>Calcule cuanto ha vivido bro, hermano, mae, wey, carnal, chaval, tío, parcero, mencho</h1>
    <form action="" method="POST">
        <input type="number" name="pp">
        <input type="submit" value="Calcular">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $zo=(int)$_POST["pp"];
        echo "Has vivido ".($zo*365) ." dias, <br>";
        echo "Has vivido ".($zo*8760) ." horas, <br>";
        echo "Has vivido ".($zo*525600) ." minutos, <br>";
        echo "Has vivido ".($zo*31536000) ." segundos, <br>";
        echo "Has vivido ".($zo*52.1429) ." semanas, <br>";
        if($zo>5){
            echo "Tu tiempo en pantalla ha sido de ".(($zo-5)*8760) ." horas";
        }
        else{
            echo "No tienes tiempo en pantalla aun o eso esperaria yo";
        }
    }
    ?>
</body>
</html>