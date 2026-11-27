<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$data = [
    'titulo' => trim((string)($_POST['titulo'] ?? '')),
    'autor' => trim((string)($_POST['autor'] ?? '')),
    'editora' => trim((string)($_POST['editora'] ?? '')),
    'isbn' => trim((string)($_POST['isbn'] ?? '')),
    'categoria' => trim((string)($_POST['categoria'] ?? '')),
    'ano_publicacao' => ($_POST['ano_publicacao'] ?? '') !== '' ? (int)$_POST['ano_publicacao'] : null,
    'quantidade' => filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT),
    'preco' => filter_var($_POST['preco'] ?? null, FILTER_VALIDATE_FLOAT),
];
if ($data['titulo'] === '' || $data['autor'] === '' || $data['quantidade'] === false || $data['quantidade'] < 0 || $data['preco'] === false || $data['preco'] < 0) {
    $_SESSION['old'] = $_POST;
    set_flash('error', 'Preencha os campos obrigatórios com valores válidos.');
    header('Location: create.php'); exit;
}
try {
    $sql = "INSERT INTO livros (titulo, autor, editora, isbn, categoria, ano_publicacao, quantidade, preco)
            VALUES (:titulo, :autor, :editora, :isbn, :categoria, :ano, :quantidade, :preco)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titulo'=>$data['titulo'], ':autor'=>$data['autor'], ':editora'=>$data['editora'],
        ':isbn'=>$data['isbn'], ':categoria'=>$data['categoria'], ':ano'=>$data['ano_publicacao'],
        ':quantidade'=>$data['quantidade'], ':preco'=>$data['preco']
    ]);
    set_flash('success', 'Livro cadastrado com sucesso!');
    header('Location: index.php'); exit;
} catch (PDOException $e) {
    $_SESSION['old'] = $_POST;
    set_flash('error', 'Não foi possível cadastrar. Verifique se o ISBN já está cadastrado.');
    header('Location: create.php'); exit;
}
