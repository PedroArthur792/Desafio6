<?php
require_once __DIR__ . '/CalculadoraGeometrica.php';

$figura = 'Quadrado';
$valor1 = '';
$valor2 = '';
$area = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $figura = $_POST['figura'] ?? 'Quadrado';
    $valor1 = (float) ($_POST['valor1'] ?? 0);
    $valor2 = (float) ($_POST['valor2'] ?? 0);

    if ($valor1 <= 0 || ($figura === 'Retângulo' && $valor2 <= 0)) {
        $erro = 'Informe valores válidos para as medidas.';
    } else {
        $calculadora = new CalculadoraGeometrica($figura, $valor1, $valor2);
        $area = $calculadora->calcularArea();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora Geométrica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Calculadora de Área</h1>
    <p>Escolha a figura, informe as medidas e calcule a área com precisão de 2 casas decimais.</p>

    <form method="post" class="form-grid">
        <label>Figura
            <select name="figura" id="figura" onchange="onFiguraChange()">
                <option value="Quadrado" <?php echo ($figura === 'Quadrado') ? 'selected' : ''; ?>>Quadrado</option>
                <option value="Retângulo" <?php echo ($figura === 'Retângulo') ? 'selected' : ''; ?>>Retângulo</option>
                <option value="Círculo" <?php echo ($figura === 'Círculo') ? 'selected' : ''; ?>>Círculo</option>
            </select>
        </label>

        <label id="label1">
            <span>Lado</span>
            <input type="number" step="0.01" name="valor1" value="<?php echo htmlspecialchars($valor1); ?>" required>
        </label>

        <label id="label2" style="display: none;">
            <span>Altura</span>
            <input type="number" step="0.01" name="valor2" value="<?php echo htmlspecialchars($valor2); ?>">
        </label>

        <button type="submit">Calcular Área</button>
    </form>

    <?php if ($erro): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if ($area !== null): ?>
        <div class="result-box">
            <h2>Resultado</h2>
            <div class="result-row"><span>Figura</span><strong><?php echo htmlspecialchars($figura); ?></strong></div>
            <div class="result-row"><span>Área</span><strong><?php echo number_format($area, 2, ',', '.'); ?> unidades²</strong></div>
        </div>
    <?php endif; ?>
</div>

<script>
function onFiguraChange() {
    const figura = document.getElementById('figura').value;
    const label1Text = document.querySelector('#label1 span');
    const label2 = document.getElementById('label2');
    const valor2Input = label2.querySelector('input');

    if (figura === 'Quadrado') {
        label1Text.textContent = 'Lado';
        label2.style.display = 'none';
        valor2Input.required = false;
    } else if (figura === 'Retângulo') {
        label1Text.textContent = 'Base';
        label2.style.display = 'block';
        valor2Input.required = true;
    } else {
        label1Text.textContent = 'Raio';
        label2.style.display = 'none';
        valor2Input.required = false;
    }
}

window.addEventListener('load', onFiguraChange);
</script>
</body>
</html>
