<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="p-5 mb-4 rounded-3 text-white" style="background: linear-gradient(135deg, #4a0000, #740001); border: 2px solid #d3a625;">
    <h1 class="display-5 fw-bold" style="color: #eeba30;">Bem-vindo ao Empório do Beco Diagonal</h1>
    <p class="fs-5">Varinhas de Olivaras, poções raras, vassouras de Quadribol e livros de feitiços de Hogwarts.</p>
    <a href="/lp3_trabalhofinal/catalogo" class="btn btn-warning btn-lg fw-bold">Ver Catálogo Completo</a>
</div>

<h3 class="mb-3">Destaques Mágicos</h3>
<div class="row g-4">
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
                    <p class="fw-bold text-success mt-auto">G$ <?= number_format($item['valor'], 2, ',', '.') ?></p>
                    <a href="/lp3_trabalhofinal/detalhes?id=<?= $item['id'] ?>" class="btn btn-sm text-white" style="background-color: #740001;">Ver Detalhes</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>