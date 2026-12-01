<!-- views/categorias/index.php -->
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php require __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action">
            <h3>Categorias</h3>
            <a href="/lp3_trabalhofinal/categorias/adicionar" class="btn btn-primary">+ Nova Categoria</a>
        </div>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Nome</th><th>Ações</th></tr></thead>
            <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['nome']) ?></td>
                        <td>
                            <a href="/lp3_trabalhofinal/categorias/editar?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="/lp3_trabalhofinal/categorias/excluir?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir esta categoria?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>