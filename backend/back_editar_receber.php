<?php
require '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];

    $stmt = $pdo->prepare("SELECT * FROM contas_receber WHERE id = ?");
    $stmt->execute([$id]);

    $conta = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>