<?php

header('Content-Type: application/json; charset=utf-8');

$acao = $_GET['acao'] ?? '';
$n1 = $_GET['n1'] ?? null;
$n2 = $_GET['n2'] ?? null;

if (empty($acao)) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    $baseUrl = "http://" . $host . $_SERVER['SCRIPT_NAME'];

    $ajuda = [
        "mensagem" => "API de Operações Matemáticas Simples",
        "descricao" => "Esta API fornece endpoints para operações matemáticas básicas e verificações lógicas.",
        "endpoints" => [
            [
                "rota" => "/somar",
                "metodo" => "GET",
                "parametros_necessarios" => "n1, n2",
                "exemplo_url" => "{$baseUrl}?acao=somar&n1=10&n2=5",
                "descricao" => "Recebe dois números e retorna a soma deles."
            ],
            [
                "rota" => "/subtrair",
                "metodo" => "GET",
                "parametros_necessarios" => "n1, n2",
                "exemplo_url" => "{$baseUrl}?acao=subtrair&n1=10&n2=5",
                "descricao" => "Subtrai o número n2 do número n1."
            ],
            [
                "rota" => "/par",
                "metodo" => "GET",
                "parametros_necessarios" => "n1",
                "exemplo_url" => "{$baseUrl}?acao=par&n1=12",
                "descricao" => "Recebe um número e informa se ele é 'Par' ou 'Impar'."
            ],
            [
                "rota" => "/quadrado",
                "metodo" => "GET",
                "parametros_necessarios" => "n1",
                "exemplo_url" => "{$baseUrl}?acao=quadrado&n1=8",
                "descricao" => "Recebe um número e retorna esse número elevado ao quadrado."
            ]
        ],
        "observacao" => "Os parâmetros devem ser passados via URL (GET)."
    ];

    echo json_encode($ajuda, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit; 
}

$resultado = 0;

switch ($acao) {
    case 'somar':
        if (!is_numeric($n1) || !is_numeric($n2)) {
            $resultado = "Erro: n1 e n2 devem ser números.";
        } else {
            $resultado = $n1 + $n2;
        }
        break;

    case 'subtrair':
        if (!is_numeric($n1) || !is_numeric($n2)) {
            $resultado = "Erro: n1 e n2 devem ser números.";
        } else {
            $resultado = $n1 - $n2;
        }
        break;

    case 'par':
        if (!is_numeric($n1)) {
            $resultado = "Erro: n1 deve ser um número.";
        } elseif ($n1 % 2 == 0) {
            $resultado = "Par";
        } else {
            $resultado = "Impar";
        }
        break;

    case 'quadrado':
        if (!is_numeric($n1)) {
            $resultado = "Erro: n1 deve ser um número.";
        } else {
            $resultado = $n1 * $n1;
        }
        break;

    default:
        $resultado = "Erro: Ação desconhecida.";
}

echo json_encode(['resultado' => $resultado], JSON_UNESCAPED_UNICODE);
?>