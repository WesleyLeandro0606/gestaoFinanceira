<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require '../backend/back_editar_pagar.php';
?>

<h2>Editar Conta a Pagar</h2>

<form method="POST" action="../backend/back_atualizar_pagar.php">

    <input type="hidden" name="id" value="<?= $conta['id'] ?>">

    <label>Descrição:</label>
    <input type="text" name="descricao"
           value="<?= htmlspecialchars($conta['descricao']) ?>" required>

    <label>Valor:</label>
    <input type="number" name="valor" step="0.01"
           value="<?= $conta['valor'] ?>" required>

    <label>Data de vencimento:</label>
    <input type="date" name="data_pagamento"
           value="<?= $conta['data_pagamento'] ?>" required>

    <button type="submit">Salvar Alterações</button>

</form>