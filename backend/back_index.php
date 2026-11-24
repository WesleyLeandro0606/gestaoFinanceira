<?php
session_start();
require '../conexao.php';

$stmt = $pdo->prepare("SELECT * FROM contas_pagar ORDER BY id DESC");
$stmt ->execute();
// fetchAll busca todos os registro retornados pela consulta
// PDO organiza os resultado em formato de array, usando o nome das colunas como indices
//$contas recebe todos esses resultados
$contasPagar = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->prepare(
    "SELECT data_pagamento,
    SUM(valor) AS total,
    COUNT(*) AS quantidade
    FROM contas_pagar
    GROUP BY data_pagamento
    ORDER BY data_pagamento ASC
    ");
    $stmt->execute();
    $totaisPagar = $stmt-> fetchAll(PDO::FETCH_ASSOC);

//contas a receber
    $stmt = $pdo->prepare("SELECT * FROM contas_receber ORDER BY id DESC");
$stmt ->execute();
$contasReceber = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare(
    "SELECT data_receber,
    SUM(valor) AS total,
    COUNT(*) AS quantidade
    FROM contas_receber
    GROUP BY data_receber
    ORDER BY data_receber ASC
    ");
    $stmt->execute();
    $totaisReceber = $stmt-> fetchAll(PDO::FETCH_ASSOC);


?>
