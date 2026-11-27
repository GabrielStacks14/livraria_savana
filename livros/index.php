<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$porPagina = 8;
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$termo = trim((string)($_GET['busca'] ?? ''));
$where = '';
$params = [];
if ($termo !== '') {
    $where = ' WHERE titulo LIKE :busca ';
    $params[':busca'] = '%' . $termo . '%';
}
$count = $pdo->prepare("SELECT COUNT(*) FROM livros {$where}");
$count->execute($params);
$total = (int)$count->fetchColumn();
$totalPaginas = max(1, (int)ceil($total / $porPagina));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $porPagina;
$sql = "SELECT * FROM livros {$where} ORDER BY titulo ASC LIMIT :limite OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) $stmt->bindValue($key, $value, PDO::PARAM_STR);
$stmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$livros = $stmt->fetchAll();

$pageTitle = 'Acervo de livros';
$activePage = 'books';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
    <div><span class="eyebrow">CATÁLOGO</span><h1>Acervo de livros</h1><p>Consulte e gerencie todos os títulos cadastrados.</p></div>
    <a class="button button-primary" href="livros/create.php">+ Cadastrar livro</a>
</div>
<div class="toolbar">
    <div class="search-box">
        <span>⌕</span>
        <input type="search" id="bookSearch" placeholder="Buscar pelo título do livro..." value="<?= e($termo) ?>" autocomplete="off">
        <span class="search-hint" id="searchStatus">Busca dinâmica</span>
    </div>
    <span class="result-count" id="resultCount"><?= $total ?> resultado(s)</span>
</div>
<div id="bookResults">
<?php if (!$livros): ?>
    <div class="empty-state"><div class="empty-icon">⌕</div><h3>Nenhum livro encontrado</h3><p>Tente outro título ou cadastre um novo livro.</p></div>
<?php else: ?>
<div class="table-wrap">
<table>
<thead><tr><th>Livro</th><th>Autor</th><th>Categoria</th><th>Quantidade</th><th>Preço</th><th>Ações</th></tr></thead>
<tbody>
<?php foreach ($livros as $livro): ?>
<tr>
    <td><div class="book-title"><?= e($livro['titulo']) ?></div><small class="muted"><?= e($livro['editora'] ?: 'Editora não informada') ?></small></td>
    <td><?= e($livro['autor']) ?></td>
    <td><span class="tag"><?= e($livro['categoria'] ?: 'Geral') ?></span></td>
    <td><?= (int)$livro['quantidade'] ?></td>
    <td>R$ <?= number_format((float)$livro['preco'], 2, ',', '.') ?></td>
    <td><div class="actions"><a class="row-link" href="livros/edit.php?id=<?= (int)$livro['id'] ?>">Editar</a>
    <form action="livros/delete.php" method="post" onsubmit="return confirm('Tem certeza que deseja excluir este livro?')">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$livro['id'] ?>">
        <button class="link-danger" type="submit">Excluir</button>
    </form></div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php if ($totalPaginas > 1): ?>
<nav class="pagination" aria-label="Paginação">
    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a class="<?= $i === $pagina ? 'current' : '' ?>" href="livros/index.php?pagina=<?= $i ?>&busca=<?= urlencode($termo) ?>"><?= $i ?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
