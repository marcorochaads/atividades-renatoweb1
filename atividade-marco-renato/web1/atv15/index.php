<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

    class Moto {
        public $marca;
        public $modelo;
    
        public function dirigir() {
            return "a moto esta rapida!";
        }
    }
    
    $moto = new Moto();
    $moto->marca = "ducati";
    $moto->modelo = "panigale";
    
    echo $moto->dirigir();
    echo "<hr>";
    
    ?>
    
</body>
</html>