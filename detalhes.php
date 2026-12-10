<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card shadow-sm p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            <?php if (!empty($produto['imagem'])): ?>
                <img src="/lp3_trabalhofinal/uploads/produtos/<?= htmlspecialchars($produto['imagem']) ?>" class="img-fluid rounded">
            <?php else: ?>
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 300px;">Sem Imagem</div>
            <?php endif; ?>
        </div>
        <div class="col-md-7">
            <span class="badge bg-warning text-dark mb-2"><?= htmlspecialchars($produto['categoria'] ?? 'Geral') ?></span>
            <h2><?= htmlspecialchars($produto['produto']) ?></h2>
            <h4 class="text-success my-3">Preço: G$ <?= number_format($produto['valor'], 2, ',', '.') ?> Galeões</h4>
            <p class="lead"><?= nl2br(htmlspecialchars($produto['descricao'])) ?></p>
            <a href="/lp3_trabalhofinal/catalogo" class="btn btn-outline-secondary mt-3">← Voltar ao Catálogo</a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>