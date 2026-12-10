<?php
// Processa a matrícula e o sorteio do Chapéu Seletor ANTES de carregar o header.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'matricular') {
    $nomeAluno = trim($_POST['nome_aluno'] ?? '');
    if (!empty($nomeAluno)) {
        $casas = [
            ['tema' => 'grifinoria', 'nome' => '🦁 Grifinória'],
            ['tema' => 'sonserina',  'nome' => '🐍 Sonserina'],
            ['tema' => 'corvinal',   'nome' => '🦅 Corvinal'],
            ['tema' => 'lufalufa',   'nome' => '🦡 Lufa-Lufa']
        ];
        $sorteada = $casas[array_rand($casas)];
        $_SESSION['casa_tema'] = $sorteada['tema'];
        $_SESSION['casa_nome'] = $sorteada['nome'];
        $_SESSION['aluno_nome'] = $nomeAluno;
    }
}

// Botão opcional para voltar ao tema neutro de Hogwarts
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'resetar_casa') {
    unset($_SESSION['casa_tema'], $_SESSION['casa_nome'], $_SESSION['aluno_nome']);
}

$resultadoQuiz = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'quiz') {
    $resultadoQuiz = (($_POST['feitico'] ?? '') === 'expelliarmus')
        ? '✅ Acertou! Expelliarmus é o feitiço de desarmamento.'
        : '❌ Quase! O feitiço de desarmamento é Expelliarmus.';
}

require __DIR__ . '/../layout/header.php';
?>

<!-- Banner Principal (Neutro de Hogwarts até o Chapéu Seletor escolher a casa) -->
<div class="p-4 mb-4 rounded-3 banner-hogwarts">
    <h2 class="fw-bold mb-1">🏰 Escola de Magia e Bruxaria de Hogwarts</h2>
    <p class="mb-3">Explore as quatro casas, conheça professores e eventos, passe pelo Chapéu Seletor e confira os itens do Beco Diagonal.</p>
    <a href="/lp3_trabalhofinal/catalogo" class="btn btn-warning btn-sm fw-bold text-dark">Ver Catálogo Completo</a>
</div>

<!-- 1. As Quatro Casas -->
<h4 class="mb-2">🛡️ Casas de Hogwarts</h4>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100 card-grifinoria">
            <div class="card-body py-2 px-3">
                <h6 class="card-title text-warning mb-1">🦁 Grifinória</h6>
                <p class="card-text small mb-1">Coragem e ousadia.</p>
                <small>Dir.: Profª. McGonagall</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 card-sonserina">
            <div class="card-body py-2 px-3">
                <h6 class="card-title text-light mb-1">🐍 Sonserina</h6>
                <p class="card-text small mb-1">Ambição e astúcia.</p>
                <small>Dir.: Prof. Snape</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 card-corvinal">
            <div class="card-body py-2 px-3">
                <h6 class="card-title text-info mb-1">🦅 Corvinal</h6>
                <p class="card-text small mb-1">Sabedoria e intelecto.</p>
                <small>Dir.: Prof. Flitwick</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 card-lufalufa">
            <div class="card-body py-2 px-3">
                <h6 class="card-title fw-bold mb-1">🦡 Lufa-Lufa</h6>
                <p class="card-text small mb-1">Lealdade e paciência.</p>
                <small>Dir.: Profª. Sprout</small>
            </div>
        </div>
    </div>
</div>

<!-- 2. Disciplinas & Eventos lado a lado -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-2 fw-bold card-header-hogwarts">📚 Disciplinas & Professores</div>
            <div class="card-body py-2 small">
                <p class="mb-1"><strong>Transfiguração:</strong> Minerva McGonagall | <strong>Poções:</strong> Severo Snape</p>
                <p class="mb-0"><strong>Feitiços:</strong> Fílio Flitwick | <strong>Herbologia:</strong> Pomona Sprout</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-2 fw-bold card-header-hogwarts">🏆 Eventos de Hogwarts</div>
            <div class="card-body py-2 small">
                <p class="mb-1"><strong>🧹 Quadribol:</strong> Campeonato anual entre as quatro casas.</p>
                <p class="mb-0"><strong>🔥 Torneio Tribruxo:</strong> Disputa mágica entre escolas europeias.</p>
            </div>
        </div>
    </div>
</div>

<!-- 3. Matrícula com Chapéu Seletor + Quiz Mágico lado a lado -->
<div class="row g-3 mb-4" id="interativo">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-2 fw-bold card-header-hogwarts">🎩 Matrícula & Chapéu Seletor</div>
            <div class="card-body py-3">
                <?php if (!empty($_SESSION['casa_nome']) && !empty($_SESSION['aluno_nome'])): ?>
                    <div class="alert alert-success py-1 small mb-2">
                        🎩 O Chapéu Seletor escolheu <strong><?= htmlspecialchars($_SESSION['casa_nome']) ?></strong> para <strong><?= htmlspecialchars($_SESSION['aluno_nome']) ?></strong>! O site agora veste as cores da sua casa!
                    </div>
                <?php endif; ?>

                <form method="POST" action="/lp3_trabalhofinal/#interativo" class="row g-2">
                    <input type="hidden" name="acao" value="matricular">
                    <div class="col-12">
                        <input type="text" name="nome_aluno" class="form-control form-control-sm" required placeholder="Digite seu nome para o Chapéu Seletor...">
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-hogwarts flex-grow-1 fw-bold">
                            Inscrever-se e Colocar o Chapéu Seletor
                        </button>
                        <?php if (!empty($_SESSION['casa_tema'])): ?>
                            <button type="submit" name="acao" value="resetar_casa" formnovalidate class="btn btn-sm btn-outline-secondary" title="Voltar às cores neutras de Hogwarts">
                                Resetar
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-2 fw-bold card-header-hogwarts">✨ Quiz Rápido de Feitiços</div>
            <div class="card-body py-3">
                <?php if (!empty($resultadoQuiz)): ?>
                    <div class="alert alert-warning py-1 small mb-2"><?= $resultadoQuiz ?></div>
                <?php endif; ?>
                <form method="POST" action="/lp3_trabalhofinal/#interativo" class="row g-2">
                    <input type="hidden" name="acao" value="quiz">
                    <div class="col-12">
                        <select name="feitico" class="form-select form-select-sm">
                            <option value="expelliarmus">Qual desarma o oponente? Expelliarmus</option>
                            <option value="lumos">Qual desarma o oponente? Lumos</option>
                            <option value="alohomora">Qual desarma o oponente? Alohomora</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-hogwarts w-100 fw-bold">
                            Verificar Resposta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 4. Itens Mágicos em Destaque -->
<h4 class="mb-2">✨ Itens Mágicos em Destaque</h4>
<div class="row g-3">
    <?php foreach ($produtos as $item): ?>
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <?php if (!empty($item['imagem'])): ?>
                    <img src="/lp3_trabalhofinal/uploads/produtos/<?= htmlspecialchars($item['imagem']) ?>" class="card-img-top" style="height: 160px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 160px;">Sem Imagem</div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column py-2">
                    <span class="badge bg-warning text-dark mb-1 align-self-start"><?= htmlspecialchars($item['categoria'] ?? 'Geral') ?></span>
                    <h6 class="card-title mb-1"><?= htmlspecialchars($item['produto']) ?></h6>
                    <p class="fw-bold text-success small mt-auto mb-2">G$ <?= number_format($item['valor'], 2, ',', '.') ?></p>
                    <a href="/lp3_trabalhofinal/detalhes?id=<?= $item['id'] ?>" class="btn btn-sm btn-hogwarts fw-bold">Ver Detalhes</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>