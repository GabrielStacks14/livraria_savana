<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Painel';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/livraria_savana/">
    <title><?= e($pageTitle) ?> | Livraria Savana</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">
        <span class="brand-mark">S</span>
        <span>Livraria <strong>Savana</strong><small>Gestão de acervo</small></span>
    </a>
    <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu">☰</button>
    <nav class="nav" id="mainNav">
        <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="index.php">Início</a>
        <a class="<?= $activePage === 'books' ? 'active' : '' ?>" href="livros/index.php">Acervo</a>
        <a class="nav-cta" href="livros/create.php">+ Novo livro</a>
    </nav>
</header>
<main class="container">
<?php if ($flash = get_flash()): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
