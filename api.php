<?php

header('Content-Type: application/json');

$acao = $_GET['acao'] ?? ''; 
$n1 = $_GET['n1'] ?? 0;
$n2 = $_GET['n2'] ?? 0;
$resultado = 0;

switch ($acao) {
    case 'somar':
        $resultado = $n1 + $n2;
        break;

    case 'subtrair':
        $resultado = $n1 - $n2;
        break;

    case 'par':
        // Sua lógica do módulo
        if ($n1 % 2 == 0) {
            $resultado = "Par";
        } else {
            $resultado = "Impar";
        }
        break;

    case 'quadrado':
        $resultado = $n1 * $n1;
        break;

    default:
        $resultado = "Erro: Ação não reconhecida. Tente: somar, subtrair, par ou quadrado.";
}

echo json_encode(['resultado' => $resultado]);
?>