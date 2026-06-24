<?php
require_once __DIR__ . '/Carro.php';

$autonomia = null;
$custo = null;
$revisao = null;
$modelo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$modelo = $_POST['modelo'] ?? '';
	$combustivel = $_POST['combustivel'] ?? 'Gasolina';
	$tanque = (float) ($_POST['tanque'] ?? 0);
	$consumo = (float) ($_POST['consumo'] ?? 0);
	$kms = (int) ($_POST['kms'] ?? 0);

	$carro = new Carro($modelo, $combustivel, $tanque, $consumo);
	$autonomia = $carro->calcularAutonomia();
	$custo = $carro->calcularCusto();
	$revisao = $carro->calcularRevisão($kms) ? 'Sim' : 'Não';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Simulador de Carro</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
	<h1>Simulador de Carro</h1>

	<form method="post">
		<label>Modelo
			<input type="text" name="modelo" value="<?php echo htmlspecialchars($modelo); ?>">
		</label>

		<label>Combustível
			<select name="combustivel">
				<option <?php if(isset($combustivel) && $combustivel=='Gasolina') echo 'selected';?>>Gasolina</option>
				<option <?php if(isset($combustivel) && $combustivel=='Diesel') echo 'selected';?>>Diesel</option>
				<option <?php if(isset($combustivel) && $combustivel=='Flex') echo 'selected';?>>Flex</option>
			</select>
		</label>

		<label>Capacidade do tanque (litros)
			<input type="number" step="0.1" name="tanque" required>
		</label>

		<label>Consumo (km por litro)
			<input type="number" step="0.1" name="consumo" required>
		</label>

		<label>Kms rodados desde a última revisão
			<input type="number" name="kms" required>
		</label>

		<div class="actions">
			<button type="submit">Calcular</button>
		</div>
	</form>

	<?php if($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
		<div class="results">
			<h2>Resultado</h2>
			<p><strong>Modelo:</strong> <?php echo htmlspecialchars($modelo); ?></p>
			<p><strong>Autonomia estimada:</strong> <?php echo htmlspecialchars($autonomia); ?> km</p>
			<p><strong>Custo aproximado do tanque:</strong> R$ <?php echo number_format($custo, 2, ',', '.'); ?></p>
			<p><strong>Revisão necessária?</strong> <?php echo $revisao; ?></p>
		</div>
	<?php endif; ?>

</div>
</body>
</html>

