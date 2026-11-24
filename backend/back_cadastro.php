<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
session_start();

require '../conexao.php';
require '../frontend/cadastro.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email =?");
    $stmt -> execute([$email]);

    if($stmt->fetch()){
        echo "Este e-mail já está cadastrado";
        // strlen é uma função para contar a quantidade de caracteres de uma strig
        //!preg_match é uma função para verificar se um texto corresponde ao padrao especifico
    } else if (strlen($senha) < 8 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[^a-zA-Z0-9]/', $senha)) {
        echo "Senha deve ter no mínimo 8 caracteres, uma letra maiúscula e um caractere especial";
    } else {
        $stmt = $pdo->prepare("INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha]);
        echo "Cadastro realizado com sucesso <a href='../frontend/login.php";
    }
}

?>