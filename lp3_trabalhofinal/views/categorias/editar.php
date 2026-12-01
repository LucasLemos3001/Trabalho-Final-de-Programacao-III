<!-- views/categorias/editar.php -->
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-layout">
    <?php require __DIR__ . '/../layout/nav.php'; ?>
    <div class="content-panel">
        <h3>Editar Categoria</h3>
        <?php if (!empty($erro)): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($categoria['nome']) ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Atualizar</button>
            <a href="/lp3_trabalhofinal/categorias" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>