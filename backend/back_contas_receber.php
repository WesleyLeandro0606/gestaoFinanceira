<?php
session_start();
require '../conexao.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $descricao = $_POST ['descricao'];
    $valor = $_POST['valor'];
    $data_pagamento = $_POST['data_receber'];

     // Verifica se algum campo está vazio
    if(empty($descricao) || empty($valor) || empty($data_pagamento)){
        header('Location: ../frontend/contas_pagar.php?erro=1');
        exit;

    } else {
          $stmt = $pdo->prepare("INSERT INTO contas_receber (descricao, valor, data_pagamento) VALUES (?, ?, ?)");
    $stmt->execute([$descricao, $valor, $data_pagamento]);
    header('Location: ../frontend/contas_pagar.php?sucesso=1');
    exit;
} 
    }


?>