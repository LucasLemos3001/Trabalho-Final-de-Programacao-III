<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2>Catálogo de Artefatos Mágicos</h2>
    <div>
        <a href="/lp3_trabalhofinal/catalogo" class="btn btn-sm <?= !isset($_GET['categoria']) ? 'btn-dark' : 'btn-outline-dark' ?>">Todas</a>
        <?php foreach ($categorias as $cat): ?>
            <a href="/lp3_trabalhofinal/catalogo?categoria=<?= $cat['id'] ?>" 
               class="btn btn-sm <?= (isset($_GET['categoria']) && $_GET['categoria'] == $cat['id']) ? 'btn-dark' : 'btn-outline-dark' ?>">
                <?= htmlspecialchars($cat['nome']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="row g-4">
    <?php if (empty($produtos)): ?>
        <div class="col-12"><p class="alert alert-info">Nenhum artefato encontrado nesta categoria.</p></div>
    <?php else: ?>
        <?php foreach ($produtos as $item): ?>
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <?php if (!empty($item['imagem'])): ?>
                        <img src="/lp3_trabalhofinal/uploads/produtos/<?= htmlspecialchars($item['imagem']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">Sem Imagem</div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-warning text-dark mb-2 align-self-start"><?= htmlspecialchars($item['categoria'] ?? 'Geral') ?></span>
                        <h5 class="card-title"><?= htmlspecialchars($item['produto']) ?></h5>
                        <p class="card-text text-muted small"><?= htmlspecialchars(substr($item['descricao'] ?? '', 0, 70)) ?>...</p>
                        <p class="fw-bold text-success mt-auto">G$ <?= number_format($item['valor'], 2, ',', '.') ?></p>
                        <a href="/lp3_trabalhofinal/detalhes?id=<?= $item['id'] ?>" class="btn btn-sm text-white" style="background-color: #740001;">Ver Detalhes</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>