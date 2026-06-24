<?php require_once("Pedido.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="page-shell">
        <section class="card">
            <header class="card-header">
                <h1>Cadastro de Pedido</h1>
                <p>Informe os dados do pedido para calcular o total.</p>
            </header>

            <form method="post" class="form-grid">
                <div class="form-group">
                    <label for="quantidade">Quantidade</label>
                    <input id="quantidade" type="number" name="quantidade" min="1" required>
                </div>

                <div class="form-group">
                    <label for="cliente">Tipo de Cliente</label>
                    <select id="cliente" name="cliente" required>
                        <option value="VIP">VIP</option>
                        <option value="Regular">Regular</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="valor">Valor Unitário</label>
                    <input id="valor" type="number" step="0.01" min="0" name="valor" required>
                </div>

                <div class="form-group">
                    <label for="nome">Nome do Produto</label>
                    <input id="nome" type="text" name="nome" required>
                </div>

                <div class="form-actions">
                    <button type="submit">Calcular Total</button>
                </div>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <?php
                $pedido = new Pedido(
                    (int) $_POST['quantidade'],
                    $_POST['cliente'],
                    (float) $_POST['valor'],
                    $_POST['nome']
                );
                ?>
                <section class="result-box">
                    <h2>Resultado</h2>
                    <div class="result-content">
                        <?php echo $pedido->exibirDetalhes(); ?><br>
                        <strong>Total a Pagar:</strong> R$ <?php echo number_format($pedido->calcular(), 2); ?>
                    </div>
                </section>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>