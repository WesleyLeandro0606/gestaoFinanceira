<?php
session_start();
require '../conexao.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $descricao = $_POST ['descricao'];
    $valor = $_POST['valor'];
    $data_pagamento = $_POST['data_pagamento'];

     // Verifica se algum campo está vazio
    if(empty($descricao) || empty($valor) || empty($data_pagamento)){
        header('Location: ../frontend/contas_receber.php?erro=1');
        exit;

    } else {
          $stmt = $pdo->prepare("INSERT INTO contas_receber (descricao, valor, data_receber) VALUES (?, ?, ?)");
    $stmt->execute([$descricao, $valor, $data_pagamento]);
    header('Location: ../frontend/contas_receber.php?sucesso=1');
    exit;
} 
    }


?>