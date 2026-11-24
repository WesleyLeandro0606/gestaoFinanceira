<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contas a Receber - Gestão de Contas</title>
</head>

<body>
    <header>
        <h1> Gestão de Contas</h1>
    </header>

    <main class="contas">
        <h2>Cadastrar</h2>

        <?php
        if (isset($_GET['sucesso'])) {
            echo "Conta cadastrada com sucesso!";
        }

        if (isset($_GET['erro'])) {
            echo "Todos os campos devem ser preenchidos!";
        }
        ?>


        <form method="POST" action="../backend/back_contas_pagar.php">

            <label> Descrição: </label>
            <input type="text" name="descricao" placeholder="Ex: Conta de luz" required>

            <label> Valor:</label>
            <input type="number" name="valor" step="0.01" min="0.01" placeholder="Ex: 150.00" required>

            <label> Data de vencimento:</label>
            <input type="date" name="data_pagamento" required>

            <button type="submit">Cadastrar Conta</button>
        </form>

        <a href="../frontend/index.php" class="btn2">Voltar para o Menu Principal</a>

    </main>
</body>

</html>