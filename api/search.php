<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

$termo = trim((string)($_GET['q'] ?? ''));
$stmt = $pdo->prepare("SELECT id, titulo, autor, editora, categoria, quantidade, preco
                       FROM livros WHERE titulo LIKE :termo ORDER BY titulo ASC LIMIT 50");
$stmt->execute([':termo' => '%' . $termo . '%']);
$livros = $stmt->fetchAll();

if (!$livros) {
    echo json_encode(['html' => '<div class="empty-state"><div class="empty-icon">⌕</div><h3>Nenhum livro encontrado</h3><p>Tente pesquisar por outro título.</p></div>', 'count' => 0], JSON_UNESCAPED_UNICODE);
    exit;
}

ob_start();
?>
<div class="table-wrap"><table>
<thead><tr><th>Livro</th><th>Autor</th><th>Categoria</th><th>Quantidade</th><th>Preço</th><th>Ações</th></tr></thead>
<tbody>
<?php foreach ($livros as $livro): ?>
<tr>
<td><div class="book-title"><?= e($livro['titulo']) ?></div><small class="muted"><?= e($livro['editora'] ?: 'Editora não informada') ?></small></td>
<td><?= e($livro['autor']) ?></td><td><span class="tag"><?= e($livro['categoria'] ?: 'Geral') ?></span></td>
<td><?= (int)$livro['quantidade'] ?></td><td>R$ <?= number_format((float)$livro['preco'], 2, ',', '.') ?></td>
<td><a class="row-link" href="livros/edit.php?id=<?= (int)$livro['id'] ?>">Editar</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php
$html = ob_get_clean();
echo json_encode(['html' => $html, 'count' => count($livros)], JSON_UNESCAPED_UNICODE);
