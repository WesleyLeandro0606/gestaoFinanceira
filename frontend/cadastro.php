<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Contas</title>
</head>
<body>
    <header>
        <h1> Gestão De Contas </h1>
    </header>

    <main class="form-container">
        <form method="POST" action="../backend/back_cadastro.php">
            <label> Nome: </label>
            <input type = "text" name="nome" required>

            <label> Email: </label>
            <input type = "email" name="email" required>

            <label> Senha: </label>
            <input type = "password" name="senha" required>

            <button type="submit"> Cadastrar</button>
        </form>
        <p> Já tem conta? <a href="../frontend/login.php"> Entrar </a></p>
    </main>
</body>
</html>