<?php
require '../conexao.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'];

$stmt = $pdo->prepare("DELETE FROM contas_receber WHERE id = ?");
$stmt ->execute([$id]);

header('Location: ../frontend/index.php');
}