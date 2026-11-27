<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$titulo = trim((string)($_POST['titulo'] ?? ''));
$autor = trim((string)($_POST['autor'] ?? ''));
$quantidade = filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT);
$preco = filter_var($_POST['preco'] ?? null, FILTER_VALIDATE_FLOAT);
if (!$id || $titulo === '' || $autor === '' || $quantidade === false || $quantidade < 0 || $preco === false || $preco < 0) {
    set_flash('error', 'Dados inválidos. Confira os campos obrigatórios.'); header('Location: index.php'); exit;
}
$ano = ($_POST['ano_publicacao'] ?? '') !== '' ? (int)$_POST['ano_publicacao'] : null;
$sql = "UPDATE livros SET titulo=:titulo, autor=:autor, editora=:editora, isbn=:isbn, categoria=:categoria,
        ano_publicacao=:ano, quantidade=:quantidade, preco=:preco WHERE id=:id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':titulo'=>$titulo, ':autor'=>$autor, ':editora'=>trim((string)($_POST['editora'] ?? '')),
    ':isbn'=>trim((string)($_POST['isbn'] ?? '')), ':categoria'=>trim((string)($_POST['categoria'] ?? '')),
    ':ano'=>$ano, ':quantidade'=>$quantidade, ':preco'=>$preco, ':id'=>$id
]);
set_flash('success', 'Dados do livro atualizados com sucesso!');
header('Location: index.php');
