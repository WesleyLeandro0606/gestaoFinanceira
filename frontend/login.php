<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestão de Contas</title>
</head>
<body>
    <header> 
       <h1> Gestão De Contas </h1>
     </header>

     <main class="form-container">
        <h2> Login </h2>

        <?php
        // está assim para mostrar o erro do else que tem no back_login.php, que está usando header
        if(isset($_GET['erro'])){
            echo "E-mail ou senha incorretos";
        }
        ?>
        
        <form method="POST" action="../backend/back_login.php">
            <label> E-mail: </label>
            <input type="email" name="email" required>


            <label> Senha: </label>
            <input type="password" name="senha" required>

            <button type="submit"> Entrar </button>
        </form>
        <p>Não tem conta? <a href="../frontend/cadastro.php"> Cadastrar </a></p>
     </main>
</body>
</html>