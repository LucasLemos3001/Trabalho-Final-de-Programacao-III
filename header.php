<?php
// Se o Chapéu Seletor já sorteou uma casa, aplica a classe no <body>; senão, usa o tema neutro de Hogwarts
$classeTema = isset($_SESSION['casa_tema']) ? 'tema-' . $_SESSION['casa_tema'] : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escola de Magia de Hogwarts - Beco Diagonal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/lp3_trabalhofinal/views/css/style.css">
</head>

<body class="<?= htmlspecialchars($classeTema) ?>">
    <header class="main-header">
        <div class="container">
            <h2>⚡ Hogwarts & Beco Diagonal</h2>
            <nav>
                <a href="/lp3_trabalhofinal/">Início</a>
                <a href="/lp3_trabalhofinal/catalogo">Catálogo</a>

                <?php if (!empty($_SESSION['casa_nome'])): ?>
                    <span class="badge bg-light text-dark"><?= htmlspecialchars($_SESSION['casa_nome']) ?></span>
                <?php endif; ?>

                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <span><?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
                    <a href="/lp3_trabalhofinal/produtos" class="btn btn-sm btn-warning text-dark fw-bold">Painel Admin</a>
                    <a href="/lp3_trabalhofinal/logout">Sair</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>