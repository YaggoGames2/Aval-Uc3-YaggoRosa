<?php 
$numero = filter_input(INPUT_GET,"numero", FILTER_SANITIZE_NUMBER_INT);
$opcaoSomaSub = filter_input(INPUT_GET,"opcaosomasub", FILTER_SANITIZE_NUMBER_INT);

$resultado = "";

 if ($opcaoSomaSub == 1) {
    for ($i = 1; $i <= 10; $i++) {
        $contador = $numero + $i;
        $resultado .= "$numero + $i = $contador <br>";
    }
} elseif ($opcaoSomaSub == 2) {
    for ($i = 1; $i <= 10; $i++) {
        $contador = $numero - $i;
        $resultado .= "$numero - $i = $contador <br>";
    }
} 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma ou Subtração</title>
</head>
<body>
    <h1>Resultado</h1>
    <?php 
    if ($numero !== null || $opcaoSomaSub !== null) {
        echo $resultado;
    }
    ?>
</body>
</html>