<?php
require_once __DIR__ . '/Calculadora.php';

$totalParcela = null;
$totalPagar = null;
$jurosPagos = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valorCompra = (float) ($_POST['valor_compra'] ?? 0);
    $parcelas = (int) ($_POST['parcelas'] ?? 0);
    $jurosMensal = (float) ($_POST['juros_mensal'] ?? 0) / 100;

    if ($valorCompra <= 0 || $parcelas <= 0 || $jurosMensal < 0) {
        $erro = 'Informe valores válidos para compra, parcelas e juros.';
    } else {
        $calculadora = new Calculadora($valorCompra, $parcelas, $jurosMensal);
        $totalParcela = $calculadora->calcularParcela();
        $totalPagar = $calculadora->calcularTotal();
        $jurosPagos = $calculadora->calcularJurosPagos();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora Financeira</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Calculadora Financeira</h1>
    <p>Use a fórmula <code>parcela = valor * (1 + juro) ^ n</code> para calcular a parcela com juros compostos.</p>

    <form method="post" class="form-grid">
        <label>Valor da compra
            <input type="number" step="0.01" name="valor_compra" value="<?php echo htmlspecialchars($_POST['valor_compra'] ?? ''); ?>" required>
        </label>

        <label>Número de parcelas
            <input type="number" name="parcelas" value="<?php echo htmlspecialchars($_POST['parcelas'] ?? ''); ?>" required>
        </label>

        <label>Taxa de juros mensal (%)
            <input type="number" step="0.01" name="juros_mensal" value="<?php echo htmlspecialchars($_POST['juros_mensal'] ?? ''); ?>" required>
        </label>

        <button type="submit">Calcular</button>
    </form>

    <?php if ($erro): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if ($totalParcela !== null): ?>
        <div class="result-box">
            <h2>Resultado</h2>
            <div class="result-row"><span>Parcela com juros</span><strong>R$ <?php echo number_format($totalParcela, 2, ',', '.'); ?></strong></div>
            <div class="result-row"><span>Total a pagar</span><strong>R$ <?php echo number_format($totalPagar, 2, ',', '.'); ?></strong></div>
            <div class="result-row"><span>Juros pagos</span><strong>R$ <?php echo number_format($jurosPagos, 2, ',', '.'); ?></strong></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
