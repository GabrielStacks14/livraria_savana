<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM livros WHERE id = :id');
    $stmt->execute([':id' => $id]);
    set_flash('success', 'Livro excluído do acervo.');
} else {
    set_flash('error', 'Livro inválido.');
}
header('Location: index.php');
