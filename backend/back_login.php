<?php
session_start();
require '../conexao.php';


if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST ['email'];
    $senha = $_POST ['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = ?");
    $stmt ->execute([$email]);
    $usuario = $stmt->fetch();

    if($usuario && $senha === $usuario['senha']){
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        // header serve para direcionar o usuário para outra página do sistema
        header('Location: ../frontend/index.php');
        exit();
        
    } else {
    
        header('Location: ../frontend/login.php?erro=1');

    }
}
?> 