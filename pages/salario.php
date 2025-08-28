<?php

$salarioUsuario = filter_input(INPUT_GET,"salarioUsuario", FILTER_VALIDATE_FLOAT);
$salarioMinimo = 1293.20;
$comparacao = $salarioUsuario/$salarioMinimo;
$formataNumero = number_format($comparacao,1,".","");


$mensagem = "Você ganha " . $formataNumero . " salários mínimos";

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salários mínimos</title>
    <link rel="stylesheet" href="./../css/estilo.css">
</head>
<body>
    <h1>Calcular quantos salários mínimos você ganha</h1>
    <div id="valor">
        <?php
            echo $mensagem;
        ?>
    </div>
</body>
</html>