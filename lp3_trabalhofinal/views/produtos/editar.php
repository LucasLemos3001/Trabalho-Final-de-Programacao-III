<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php require __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <h3>Editar Produto</h3>
        <?php if (!empty($erro)): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nome do Produto</label>
                <input type="text" name="produto" class="form-control" value="<?= htmlspecialchars($dado['produto']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Categoria</label>
                <select name="categoria_id" class="form-select" required>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $dado['categoria_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Valor (Galeões)</label>
                <input type="number" step="0.01" name="valor" class="form-control" value="<?= $dado['valor'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($dado['descricao']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Nova Imagem (opcional)</label>
                <input type="file" name="imagem" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="/lp3_trabalhofinal/produtos" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>