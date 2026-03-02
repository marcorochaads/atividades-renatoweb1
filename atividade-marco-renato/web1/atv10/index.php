<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

    $pessoa = [
        "nome" => "marco",
        "idade" => 20,
        "trabalho" => "lava jato"
    ];
    echo $pessoa["nome"] . " - " . $pessoa["trabalho"];
    echo "<hr>";


    ?>

</body>
</html>