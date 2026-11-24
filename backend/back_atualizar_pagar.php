<?php
require '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    $data_pagamento = $_POST['data_pagamento'];

    $stmt = $pdo->prepare("
        UPDATE contas_pagar
        SET descricao = ?, valor = ?, data_pagamento = ?
        WHERE id = ?
    ");

    $stmt->execute([$descricao, $valor, $data_pagamento, $id]);

    header('Location: ../frontend/index.php');
    exit;
}
?>