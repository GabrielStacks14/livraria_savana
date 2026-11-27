<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$totalLivros = (int)$pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();
$totalExemplares = (int)$pdo->query("SELECT COALESCE(SUM(quantidade), 0) FROM livros")->fetchColumn();
$valorAcervo = (float)$pdo->query("SELECT COALESCE(SUM(quantidade * preco), 0) FROM livros")->fetchColumn();
$recentes = $pdo->query("SELECT id, titulo, autor, quantidade, preco FROM livros ORDER BY created_at DESC, id DESC LIMIT 5")->fetchAll();

$pageTitle = 'Painel inicial';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <span class="eyebrow">PAINEL ADMINISTRATIVO</span>
        <h1>Seu acervo, <em>em boas mãos.</em></h1>
        <p>Organize, acompanhe e mantenha os livros da Livraria Savana sempre atualizados.</p>
        <a class="button button-light" href="livros/create.php">Cadastrar livro <span>→</span></a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="book book-one"></div><div class="book book-two"></div><div class="book book-three"></div>
        <div class="plant">✳</div>
    </div>
</section>

<section class="section-heading">
    <div><span class="eyebrow">VISÃO GERAL</span><h2>Resumo do acervo</h2></div>
    <a class="text-link" href="livros/index.php">Ver todos os livros →</a>
</section>
<section class="stats-grid">
    <article class="stat-card"><div class="stat-icon">▤</div><span>Livros cadastrados</span><strong><?= number_format($totalLivros, 0, ',', '.') ?></strong><small>Títulos diferentes no catálogo</small></article>
    <article class="stat-card"><div class="stat-icon">▥</div><span>Exemplares disponíveis</span><strong><?= number_format($totalExemplares, 0, ',', '.') ?></strong><small>Soma das quantidades cadastradas</small></article>
    <article class="stat-card"><div class="stat-icon">R$</div><span>Valor estimado do acervo</span><strong>R$ <?= number_format($valorAcervo, 2, ',', '.') ?></strong><small>Quantidade × preço por livro</small></article>
</section>

<section class="section-heading recent-heading">
    <div><span class="eyebrow">ATUALIZAÇÕES</span><h2>Cadastros recentes</h2></div>
</section>
<?php if (!$recentes): ?>
    <div class="empty-state"><div class="empty-icon">▤</div><h3>Seu acervo está começando</h3><p>Cadastre o primeiro livro para visualizar os indicadores aqui.</p><a class="button button-primary" href="livros/create.php">Cadastrar primeiro livro</a></div>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead><tr><th>Título</th><th>Autor</th><th>Quantidade</th><th>Preço</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($recentes as $livro): ?>
        <tr>
            <td class="book-title"><?= e($livro['titulo']) ?></td>
            <td><?= e($livro['autor']) ?></td>
            <td><?= (int)$livro['quantidade'] ?></td>
            <td>R$ <?= number_format((float)$livro['preco'], 2, ',', '.') ?></td>
            <td><a class="row-link" href="livros/edit.php?id=<?= (int)$livro['id'] ?>">Editar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
