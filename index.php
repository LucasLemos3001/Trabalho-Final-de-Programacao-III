<!-- views/usuarios/index.php -->
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php require __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action">
            <h3>Usuários</h3>
            <a href="/lp3_trabalhofinal/usuarios/adicionar" class="btn btn-primary">+ Novo Usuário</a>
        </div>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ações</th></tr></thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <a href="/lp3_trabalhofinal/usuarios/editar?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="/lp3_trabalhofinal/usuarios/excluir?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este usuário?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>