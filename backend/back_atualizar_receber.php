<?php
require '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    $data_receber = $_POST['data_receber'];

    $stmt = $pdo->prepare("
        UPDATE contas_receber
        SET descricao = ?, valor = ?, data_receber = ?
        WHERE id = ?
    ");

    $stmt->execute([$descricao, $valor, $data_receber, $id]);

    header('Location: ../frontend/index.php');
    exit;
}
?>