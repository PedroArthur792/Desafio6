<?php require_once 'Aluno.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="page-shell">
        <section class="card">
            <header class="card-header">
                <h1>Cadastro de Aluno</h1>
                <p>Informe os dados para calcular a média.</p>
            </header>

            <form method="post" class="form-grid">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input id="nome" type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label for="curso">Curso</label>
                    <input id="curso" type="text" name="curso" required>
                </div>
                <div class="form-group">
                    <label for="nota1">Nota 1</label>
                    <input id="nota1" type="number" name="nota1" step="0.01" min="0" max="10" required>
                </div>
                <div class="form-group">
                    <label for="nota2">Nota 2</label>
                    <input id="nota2" type="number" name="nota2" step="0.01" min="0" max="10" required>
                </div>
                <div class="form-group">
                    <label for="nota3">Nota 3</label>
                    <input id="nota3" type="number" name="nota3" step="0.01" min="0" max="10" required>
                </div>
                <button type="submit">Calcular Média</button>
            </form>
            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <?php
                $aluno = new Aluno(
                    $_POST['nome'],
                    $_POST['curso'],
                    (float) $_POST['nota1'],
                    (float) $_POST['nota2'],
                    (float) $_POST['nota3']
                );
                ?>
                <section class="result-box">
                    <h2>Resultado</h2>
                    <div class="result-content">
                        Média: <?php echo number_format($aluno->calcularMedia(), 2); ?><br>
                        Resultado: <?php $aluno->exibirAprovado(); ?>   
                    </div>
                </section>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>