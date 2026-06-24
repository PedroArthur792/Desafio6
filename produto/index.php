<?php
session_start();
require_once __DIR__ . '/Produto.php';

$resultado = null;
$produto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['acao']) && $_POST['acao'] === 'criar') {
        $nome = $_POST['nome'] ?? '';
        $preco = (float) ($_POST['preco'] ?? 0);
        $quantidade = (int) ($_POST['quantidade'] ?? 0);
        
        $produto = new Produto($nome, $preco, $quantidade);
        $_SESSION['produto'] = serialize($produto);
        $resultado = "Produto criado com sucesso!";
    } elseif (isset($_POST['acao']) && $_POST['acao'] === 'subtrair' && isset($_SESSION['produto'])) {
        $produto = unserialize($_SESSION['produto']);
        $qtd = (int) ($_POST['quantidade_operacao'] ?? 0);
        $resultado = $produto->subtrairEstoque($qtd);
        $_SESSION['produto'] = serialize($produto);
    } elseif (isset($_POST['acao']) && $_POST['acao'] === 'adicionar' && isset($_SESSION['produto'])) {
        $produto = unserialize($_SESSION['produto']);
        $qtd = (int) ($_POST['quantidade_operacao'] ?? 0);
        $resultado = $produto->adicionarEstoque($qtd);
        $_SESSION['produto'] = serialize($produto);
    } elseif (isset($_POST['acao']) && $_POST['acao'] === 'carregar' && isset($_SESSION['produto'])) {
        $produto = unserialize($_SESSION['produto']);
    }
}

// Carregar produto se existir na sessão
if (!$produto && isset($_SESSION['produto'])) {
    $produto = unserialize($_SESSION['produto']);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gerenciador de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Gerenciador de Produtos</h1>

    <?php if (!$produto): ?>
        <div class="form-section">
            <h2>Criar Novo Produto</h2>
            <form method="post">
                <label>Nome do Produto
                    <input type="text" name="nome" required>
                </label>

                <label>Preço (R$)
                    <input type="number" step="0.01" name="preco" required>
                </label>

                <label>Quantidade em Estoque
                    <input type="number" name="quantidade" required>
                </label>

                <button type="submit" name="acao" value="criar">Criar Produto</button>
            </form>
        </div>
    <?php else: ?>
        <div class="produto-info">
            <h2>Produto: <?php echo htmlspecialchars($produto->getNome()); ?></h2>
            <p><strong>Preço:</strong> R$ <?php echo number_format($produto->getPreco(), 2, ',', '.'); ?></p>
            <p><strong>Quantidade em Estoque:</strong> <?php echo $produto->getQuantidade(); ?> unidades</p>
            <p><strong>Valor Total em Estoque:</strong> R$ <?php echo number_format($produto->calcularTotal(), 2, ',', '.'); ?></p>
        </div>

        <div class="form-section">
            <h3>Gerenciar Estoque</h3>
            <form method="post">
                <label>Quantidade
                    <input type="number" name="quantidade_operacao" required>
                </label>
                <div class="buttons">
                    <button type="submit" name="acao" value="adicionar" class="btn-success">Adicionar ao Estoque</button>
                    <button type="submit" name="acao" value="subtrair" class="btn-warning">Subtrair do Estoque</button>
                </div>
            </form>

            <form method="post" style="margin-top: 16px;">
                <button type="submit" name="acao" value="criar" class="btn-danger">Criar Novo Produto</button>
            </form>
        </div>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <div class="resultado">
            <?php echo htmlspecialchars($resultado); ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
