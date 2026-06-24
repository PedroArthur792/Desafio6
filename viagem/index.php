<?php
require_once __DIR__ . '/Viagem.php';

$velocidadeMedia = null;
$consumoTotal = null;
$custoTotal = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $distancia = (float) ($_POST['distancia'] ?? 0);
    $origem = trim($_POST['origem'] ?? '');
    $destino = trim($_POST['destino'] ?? '');
    $tempo = (float) ($_POST['tempo'] ?? 0);
    $tipo = $_POST['tipo'] ?? 'Ida e Volta';
    $consumo = (float) ($_POST['consumo'] ?? 0);
    $precoCombustivel = (float) ($_POST['preco_combustivel'] ?? 0);

    if ($distancia <= 0 || $tempo <= 0 || $consumo <= 0 || $precoCombustivel <= 0 || empty($origem) || empty($destino)) {
        $erro = 'Preencha todos os campos corretamente.';
    } else {
        $viagem = new Viagem($distancia, $origem, $destino, $tempo, $tipo, $consumo);
        $velocidadeMedia = $viagem->calcularVelocidadeMedia();
        $consumoTotal = $viagem->consumoCombustivel();
        $custoTotal = $viagem->calcularCustoViagem($precoCombustivel);
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora de Viagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
    <div class="panel">
        <h1>Calculadora de Viagem</h1>
        <p>Informe os dados da viagem para calcular a velocidade média, o consumo de combustível e o custo total.</p>

        <form method="post" class="form-grid">
            <label>Origem
                <input type="text" name="origem" value="<?php echo htmlspecialchars($_POST['origem'] ?? ''); ?>" required>
            </label>

            <label>Destino
                <input type="text" name="destino" value="<?php echo htmlspecialchars($_POST['destino'] ?? ''); ?>" required>
            </label>

            <label>Distância (km)
                <input type="number" step="0.1" name="distancia" value="<?php echo htmlspecialchars($_POST['distancia'] ?? ''); ?>" required>
            </label>

            <label>Tempo (h)
                <input type="number" step="0.1" name="tempo" value="<?php echo htmlspecialchars($_POST['tempo'] ?? ''); ?>" required>
            </label>

            <label>Consumo (km/l)
                <input type="number" step="0.1" name="consumo" value="<?php echo htmlspecialchars($_POST['consumo'] ?? ''); ?>" required>
            </label>

            <label>Preço do Combustível (R$)
                <input type="number" step="0.01" name="preco_combustivel" value="<?php echo htmlspecialchars($_POST['preco_combustivel'] ?? ''); ?>" required>
            </label>

            <label>Tipo de viagem
                <select name="tipo">
                    <option value="Ida" <?php echo (($_POST['tipo'] ?? '') === 'Ida') ? 'selected' : ''; ?>>Ida</option>
                    <option value="Ida e Volta" <?php echo (($_POST['tipo'] ?? '') === 'Ida e Volta') ? 'selected' : ''; ?>>Ida e Volta</option>
                    <option value="Apenas Ida" <?php echo (($_POST['tipo'] ?? '') === 'Apenas Ida') ? 'selected' : ''; ?>>Apenas Ida</option>
                </select>
            </label>

            <button type="submit">Calcular Viagem</button>
        </form>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if ($velocidadeMedia !== null): ?>
            <div class="result-box">
                <h2>Resumo da Viagem</h2>
                <div class="result-row"><span>Origem</span><strong><?php echo htmlspecialchars($origem); ?></strong></div>
                <div class="result-row"><span>Destino</span><strong><?php echo htmlspecialchars($destino); ?></strong></div>
                <div class="result-row"><span>Tipo</span><strong><?php echo htmlspecialchars($tipo); ?></strong></div>
                <div class="result-row"><span>Velocidade média</span><strong><?php echo number_format($velocidadeMedia, 2, ',', '.'); ?> km/h</strong></div>
                <div class="result-row"><span>Consumo total</span><strong><?php echo number_format($consumoTotal, 2, ',', '.'); ?> litros</strong></div>
                <div class="result-row"><span>Custo da viagem</span><strong>R$ <?php echo number_format($custoTotal, 2, ',', '.'); ?></strong></div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
