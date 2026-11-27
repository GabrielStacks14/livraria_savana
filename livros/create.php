<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Cadastrar livro';
$activePage = 'books';
$livro = ['titulo'=>'','autor'=>'','editora'=>'','isbn'=>'','categoria'=>'','ano_publicacao'=>'','quantidade'=>'1','preco'=>''];
$erro = $_SESSION['form_error'] ?? '';
unset($_SESSION['form_error']);
if (!empty($_SESSION['old'])) { $livro = array_merge($livro, $_SESSION['old']); unset($_SESSION['old']); }
require __DIR__ . '/../includes/header.php';
?>
<div class="form-page">
    <a class="back-link" href="livros/index.php">← Voltar ao acervo</a>
    <div class="page-heading"><div><span class="eyebrow">NOVO CADASTRO</span><h1>Adicionar livro</h1><p>Preencha as informações para incluir um título no acervo.</p></div></div>
    <?php if ($erro): ?><div class="alert error"><?= e($erro) ?></div><?php endif; ?>
    <form class="form-card" action="livros/store.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions"><a class="button button-outline" href="livros/index.php">Cancelar</a><button class="button button-primary" type="submit">Salvar livro</button></div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
