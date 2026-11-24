<?php
require '../backend/back_index.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index - Gestão De Contas</title>
</head>

<body>
    <header>
        <h1> Gestão De Contas </h1>
    </header>

    <main>
        <div class="hero">
            <h3> Contas a Pagar</h3>
            <!-- foreach é uma estrutura de repetição -->

            <?php foreach ($contasPagar as $conta): ?>

                <p>
                    Descrição: <?= htmlspecialchars($conta['descricao']) ?><br>
                    Valor: R$ <?= number_format($conta['valor'], 2, ',', '.') ?><br>
                    Vencimento: <?= date('d/m/Y', strtotime($conta['data_pagamento'])) ?>

                <form method="POST" action="../backend/excluir_pagar.php" onsubmit="return confirm('Tem certeza que deseja excluir está conta?')">
                    <input type="hidden" name="id" value="<?= $conta['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>

                <form method="POST" action="editar_contas_pagar.php">
                    <input type="hidden" name="id" value="<?= $conta['id'] ?>">
                    <button type="submit">Editar</button>
                </form>



                </p>

            <?php endforeach; ?>

            <h3>Resumo de Contas a Pagar</h3>

            <?php foreach ($totaisPagar as $total): ?>

                <p>
                    Vencimento:
                    <?= date('d/m/Y', strtotime($total['data_pagamento'])) ?>
                    <br>

                    Quantidade:
                    <?= $total['quantidade'] ?>
                    <br>

                    Total:
                    R$ <?= number_format($total['total'], 2, ',', '.') ?>
                </p>

            <?php endforeach; ?>

            <a href="contas_pagar.php" class="btn">Cadastrar Nova Conta a Pagar</a>

            <h3> Contas a Receber</h3>

            <?php foreach ($contasReceber as $conta): ?>

                <p>
                    Descrição: <?= htmlspecialchars($conta['descricao']) ?><br>
                    Valor: R$ <?= number_format($conta['valor'], 2, ',', '.') ?><br>
                    Vencimento: <?= date('d/m/Y', strtotime($conta['data_receber'])) ?>

                <form method="POST" action="../backend/excluir_receber.php" onsubmit="return confirm('Tem certeza que deseja excluir está conta?')">
                    <input type="hidden" name="id" value="<?= $conta['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>

                <form method="POST" action="editar_contas_receber.php">
                    <input type="hidden" name="id" value="<?= $conta['id'] ?>">
                    <button type="submit">Editar</button>
                </form>



                </p>

            <?php endforeach; ?>

            <h3>Resumo de Contas a Receber</h3>

            <?php foreach ($totaisReceber as $total): ?>

                <p>
                    Vencimento:
                    <?= date('d/m/Y', strtotime($total['data_receber'])) ?>
                    <br>

                    Quantidade:
                    <?= $total['quantidade'] ?>
                    <br>

                    Total:
                    R$ <?= number_format($total['total'], 2, ',', '.') ?>
                </p>

            <?php endforeach; ?>

            <a href="contas_receber.php" class="btn">Cadastrar Nova Conta a Receber</a>
        </div>
    </main>

</body>

</html>