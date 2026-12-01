<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php require __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <div class="header-action">
            <h3>Produtos (Artefatos Mágicos)</h3>
            <a href="/lp3_trabalhofinal/produtos/adicionar" class="btn btn-primary">+ Novo Produto</a>
        </div>
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Valor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td>
                            <?php if (!empty($p['imagem'])): ?>
                                <img src="/lp3_trabalhofinal/uploads/produtos/<?= htmlspecialchars($p['imagem']) ?>" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['produto']) ?></td>
                        <td><?= htmlspecialchars($p['categoria'] ?? '-') ?></td>
                        <td>G$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
                        <td>
                            <a href="/lp3_trabalhofinal/produtos/editar?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="/lp3_trabalhofinal/produtos/excluir?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este artefato?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>