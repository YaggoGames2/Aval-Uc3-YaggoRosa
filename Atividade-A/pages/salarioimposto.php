<?php
$valorHoraTrabalhada = filter_input(INPUT_GET, "valorHora", FILTER_VALIDATE_FLOAT);
$numeroHorasMes = filter_input(INPUT_GET, "numeroHoras", FILTER_VALIDATE_FLOAT);

$salarioLiquido = 0;
$imposto = 0;

 $salarioBruto = $valorHoraTrabalhada * $numeroHorasMes;

    if ($salarioBruto < 2000) {
        $imposto = $salarioBruto * 0.05;
    } 

 $salarioLiquido = $salarioBruto - $imposto;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salário</title>
</head>
<body>
    <h1>O salário será:</h1>
    <p>Valor pago em impostos: R$ <?php echo number_format($imposto, 2, ',', '.'); ?></p>
    <p>Salário líquido final: R$ <?php echo number_format($salarioLiquido, 2, ',', '.'); ?></p>
</body>
</html>


