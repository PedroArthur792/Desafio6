<?php
require_once __DIR__ . '/Conversor.php';

$resultado = null;
$erro = null;
$valor_original = '';
$moeda_origem = 'USD';
$moeda_destino = 'BRL';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $valor = (float) ($_POST['valor'] ?? 0);
        $moeda_origem = $_POST['moeda_origem'] ?? 'USD';
        $moeda_destino = $_POST['moeda_destino'] ?? 'BRL';
        $valor_original = $valor;

        if ($valor <= 0) {
            $erro = "Digite um valor maior que zero.";
        } elseif ($moeda_origem === $moeda_destino) {
            $erro = "Selecione moedas diferentes.";
        } else {
            $conversor = new Conversor($valor, $moeda_origem, $moeda_destino);
            $resultado = $conversor->converter();
        }
    } catch (Exception $e) {
        $erro = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conversor de Moedas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Conversor de Moedas</h1>
    
    <div class="form-section">
        <form method="post">
            <div class="input-group">
                <label>Valor
                    <input type="number" step="0.01" name="valor" value="<?php echo htmlspecialchars($valor_original); ?>" required>
                </label>

                <label>Moeda de Origem
                    <select name="moeda_origem">
                        <option value="USD" <?php echo $moeda_origem === 'USD' ? 'selected' : ''; ?>>USD - Dólar Americano</option>
                        <option value="BRL" <?php echo $moeda_origem === 'BRL' ? 'selected' : ''; ?>>BRL - Real Brasileiro</option>
                        <option value="EUR" <?php echo $moeda_origem === 'EUR' ? 'selected' : ''; ?>>EUR - Euro</option>
                    </select>
                </label>
            </div>

            <div class="arrow">⇄</div>

            <div class="input-group">
                <label>Moeda de Destino
                    <select name="moeda_destino">
                        <option value="USD" <?php echo $moeda_destino === 'USD' ? 'selected' : ''; ?>>USD - Dólar Americano</option>
                        <option value="BRL" <?php echo $moeda_destino === 'BRL' ? 'selected' : ''; ?>>BRL - Real Brasileiro</option>
                        <option value="EUR" <?php echo $moeda_destino === 'EUR' ? 'selected' : ''; ?>>EUR - Euro</option>
                    </select>
                </label>
            </div>

            <button type="submit">Converter</button>
        </form>
    </div>

    <?php if ($erro): ?>
        <div class="erro">
            ⚠ <?php echo htmlspecialchars($erro); ?>
        </div>
    <?php endif; ?>

    <?php if ($resultado !== null): ?>
        <div class="resultado">
            <h2>Resultado da Conversão</h2>
            <p class="conversao">
                <span class="valor-original"><?php echo number_format($valor_original, 2, ',', '.'); ?></span>
                <span class="moeda"><?php echo htmlspecialchars($moeda_origem); ?></span>
                <span class="igual">=</span>
                <span class="valor-convertido"><?php echo number_format($resultado, 2, ',', '.'); ?></span>
                <span class="moeda"><?php echo htmlspecialchars($moeda_destino); ?></span>
            </p>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
