<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM livros WHERE id = :id');
$stmt->execute([':id' => $id ?: 0]);
$livro = $stmt->fetch();
if (!$livro) { set_flash('error', 'Livro não encontrado.'); header('Location: index.php'); exit; }
$pageTitle = 'Editar livro';
$activePage = 'books';
require __DIR__ . '/../includes/header.php';
?>
<div class="form-page">
    <a class="back-link" href="livros/index.php">← Voltar ao acervo</a>
    <div class="page-heading"><div><span class="eyebrow">ATUALIZAÇÃO</span><h1>Editar livro</h1><p>Altere os dados do título selecionado.</p></div></div>
    <form class="form-card" action="livros/update.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$livro['id'] ?>">
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions"><a class="button button-outline" href="livros/index.php">Cancelar</a><button class="button button-primary" type="submit">Salvar alterações</button></div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
