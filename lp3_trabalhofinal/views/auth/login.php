<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header text-white text-center" style="background-color: #740001;">
                <h4 class="mb-0">Acesso ao Ministério da Magia</h4>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
                <?php endif; ?>
                <form method="POST" action="/lp3_trabalhofinal/login">
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" required placeholder="admin@hogwarts.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" required placeholder="123">
                    </div>
                    <button type="submit" class="btn w-100 text-white fw-bold" style="background-color: #740001;">Entrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>