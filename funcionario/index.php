<?php require_once 'Funcionario.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-shell">
        <section class="card">
            <header class="card-header">
                <h1>Cadastro de Funcionário</h1>
                <p>Informe os dados para calcular a remuneração final.</p>
            </header>

            <form method="post" class="form-grid">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input id="nome" type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label for="cargo">Cargo</label>
                    <input id="cargo" type="text" name="cargo" required>
                </div>
                <div class="form-group">
                    <label for="salario">Salário</label>
                    <input id="salario" type="number" step="0.01" name="salario" required>
                </div>
                <div class="form-group">
                    <label for="carga">Carga Horária Semanal</label>
                    <input id="carga" type="number" name="carga" required>
                </div>
                <div class="form-group">
                    <label for="bonus">Bônus</label>
                    <input id="bonus" type="number" step="0.01" name="bonus" required>
                </div>
                <div class="form-group">
                    <label for="extras">Horas Extras</label>
                    <input id="extras" type="number" name="extras" required>
                </div>
                <div class="form-actions">
                    <button type="submit">Calcular</button>
                </div>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <?php
                $func = new Funcionario(
                    $_POST['nome'],
                    $_POST['cargo'],
                    (float) $_POST['salario'],
                    (int) $_POST['carga']
                );
                ?>
                <section class="result-box">
                    <h2>Resultado</h2>
                    <div class="result-content">
                        <?php echo $func->exibirDetalhes((float) $_POST['bonus'], (int) $_POST['extras']); ?>
                    </div>
                </section>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
