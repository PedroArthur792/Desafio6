<?php
require_once __DIR__ . '/ReservaHotel.php';

$nome = '';
$noites = '';
$tipoQuarto = 'Simples';
$mensagem = null;
$valorFinal = null;
$desconto = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $noites = (int) ($_POST['noites'] ?? 0);
    $tipoQuarto = $_POST['tipoQuarto'] ?? 'Simples';

    if (empty($nome) || $noites <= 0) {
        $erro = 'Informe o nome do hóspede e o número de noites corretamente.';
    } else {
        $reserva = new ReservaHotel($nome, $noites, $tipoQuarto);
        $valorFinal = $reserva->valorComDesconto();
        $desconto = $reserva->valorTotal() - $valorFinal;
        $mensagem = $reserva->mensagemBoasVindas();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reserva de Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Reserva de Hotel</h1>
    <p>Preencha os dados abaixo para calcular o valor da hospedagem e verificar desconto para reservas acima de 5 noites.</p>

    <form method="post" class="form-grid">
        <label>Nome do hóspede
            <input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
        </label>

        <label>Número de noites
            <input type="number" name="noites" min="1" value="<?php echo htmlspecialchars($noites); ?>" required>
        </label>

        <label>Tipo de quarto
            <select name="tipoQuarto">
                <option value="Simples" <?php echo ($tipoQuarto === 'Simples') ? 'selected' : ''; ?>>Simples - R$ 120</option>
                <option value="Luxo" <?php echo ($tipoQuarto === 'Luxo') ? 'selected' : ''; ?>>Luxo - R$ 200</option>
                <option value="Suíte" <?php echo ($tipoQuarto === 'Suíte') ? 'selected' : ''; ?>>Suíte - R$ 350</option>
            </select>
        </label>

        <button type="submit">Calcular Reserva</button>
    </form>

    <?php if ($erro): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if ($mensagem): ?>
        <div class="result-box">
            <h2><?php echo htmlspecialchars($mensagem); ?></h2>
            <div class="result-row"><span>Quarto</span><strong><?php echo htmlspecialchars($tipoQuarto); ?></strong></div>
            <div class="result-row"><span>Noites</span><strong><?php echo number_format($noites, 0, ',', '.'); ?></strong></div>
            <div class="result-row"><span>Valor final</span><strong>R$ <?php echo number_format($valorFinal, 2, ',', '.'); ?></strong></div>
            <div class="result-row"><span>Desconto aplicável</span><strong>R$ <?php echo number_format($desconto, 2, ',', '.'); ?></strong></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
