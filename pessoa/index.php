<?php
require_once __DIR__ . '/Pessoa.php';

$nome = '';
$peso = '';
$altura = '';
$imc = null;
$classificacao = null;
$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $peso = (float) ($_POST['peso'] ?? 0);
    $altura = (float) ($_POST['altura'] ?? 0);

    if (empty($nome) || $peso <= 0 || $altura <= 0) {
        $erro = 'Preencha nome, peso e altura corretamente.';
    } else {
        $pessoa = new Pessoa($nome, $peso, $altura);
        $imc = $pessoa->calcularIMC();
        $classificacao = $pessoa->classificarIMC();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora de IMC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Calculadora de IMC</h1>
    <p>Informe seu nome, peso e altura para calcular o IMC e ver a classificação.</p>

    <form method="post" class="form-grid">
        <label>Nome
            <input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
        </label>

        <label>Peso (kg)
            <input type="number" step="0.1" name="peso" value="<?php echo htmlspecialchars($peso); ?>" required>
        </label>

        <label>Altura (m)
            <input type="number" step="0.01" name="altura" value="<?php echo htmlspecialchars($altura); ?>" required>
        </label>

        <button type="submit">Calcular IMC</button>
    </form>

    <?php if ($erro): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if ($imc !== null): ?>
        <div class="result-box">
            <h2>Resultado</h2>
            <div class="result-row"><span>Nome</span><strong><?php echo htmlspecialchars($nome); ?></strong></div>
            <div class="result-row"><span>IMC</span><strong><?php echo number_format($imc, 2, ',', '.'); ?></strong></div>
            <div class="result-row"><span>Classificação</span><strong><?php echo htmlspecialchars($classificacao); ?></strong></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
