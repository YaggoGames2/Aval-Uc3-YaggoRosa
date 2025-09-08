<?php

$numero1 = filter_input(INPUT_GET, "numero1", FILTER_VALIDATE_INT);
$numero2 = filter_input(INPUT_GET, "numero2", FILTER_VALIDATE_INT);
$numero3 = filter_input(INPUT_GET, "numero3", FILTER_VALIDATE_INT);

$pares = 0;
$impares = 0;
$resultado = "";

if ($numero1 !== false && $numero2 !== false && $numero3 !== false) {
    $numeros = [$numero1, $numero2, $numero3];
foreach ($numeros as $numero) {
    if ($numero % 2 == 0) {
        $pares++;
    } else {
        $impares++;
    }
}
$resultado = "Números digitados: $numero1, $numero2, $numero3 <br>";
$resultado .= "Números pares: $pares <br>";
$resultado .= "Números ímpares: $impares <br>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pares e Ímpares</title>
</head>
<body>
    <h1>Resultado</h1>
 <p><?php echo $resultado?></p>
</body>
</html>

