<?php
// src/Views/dashboard.php
require_once __DIR__ . '/../Controllers/ChaveController.php';

$controller = new ChaveController($pdo);
$chaves = $controller->listarTudo();
$stats = $controller->obterEstatisticas();

// Listar funcionários para o Modal de retirada
$funcionarios = $pdo->query("SELECT id, nome FROM funcionarios ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl mt-4">
        
        <div class="row row-cards mb-4">
            <div class="col-sm-4 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">🔑</span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">Total de Chaves</div>
                                <div class="text-muted"><?= $stats['total'] ?> cadastradas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-warning text-white avatar">🏃</span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">Em Uso</div>
                                <div class="text-muted"><?= $stats['em_uso'] ?> chaves fora</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-success text-white avatar">✅</span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">Disponíveis</div>
                                <div class="text-muted"><?= ($stats['total'] - $stats['em_uso']) ?> prontas para uso</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-2 mb-3 align-items-center">
            <div class="col">
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                    </span>
                    <input type="text" id="buscaChave" class="form-control" placeholder="Buscar por porta, código ou setor..." aria-label="Buscar chaves">
                </div>
            </div>
            <div class="col-auto">
                <select id="filtroStatus" class="form-select">
                    <option value="todos">Todos os Status</option>
                    <option value="disponivel">Disponíveis</option>
                    <option value="retirada">Em Uso</option>
                </select>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-striped" id="tabelaChaves">
                    <thead>
                        <tr>
                            <th>Cód / Porta</th>
                            <th>Setor</th>
                            <th>Status Atual</th>
                            <th>Responsável</th>
                            <th class="w-1">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($chaves as $c): ?>
                        <tr class="item-chave" data-status="<?= $c['status'] ?>">
                            <td>
                                <div class="font-weight-medium"><?= $c['nome_porta'] ?></div>
                                <div class="text-muted small"><?= $c['codigo'] ?></div>
                            </td>
                            <td class="text-muted"><?= $c['setor_nome'] ?></td>
                            <td>
                                <span class="badge bg-<?= $c['status'] == 'disponivel' ? 'success' : 'danger' ?>-lt">
                                    <?= strtoupper($c['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if($c['status'] == 'retirada'): ?>
                                    <div class="small"><strong><?= $c['func_nome'] ?></strong></div>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($c['status'] == 'disponivel'): ?>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-retirar-<?= $c['id'] ?>">
                                        Retirar
                                    </button>
                                <?php else: ?>
                                    <form method="POST" action="/devolver" style="margin:0;">
                                        <input type="hidden" name="chave_id" value="<?= $c['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-primary">Devolver</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <div class="modal modal-blur fade" id="modal-retirar-<?= $c['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <form method="POST" action="/retirar">
                                        <input type="hidden" name="chave_id" value="<?= $c['id'] ?>">
                                        <div class="modal-body">
                                            <div class="modal-title">Retirar: <?= $c['nome_porta'] ?></div>
                                            <div class="mb-3">
                                                <label class="form-label">Selecione o Funcionário</label>
                                                <select name="funcionario_id" class="form-select" required>
                                                    <option value="">Escolha...</option>
                                                    <?php foreach($funcionarios as $f): ?>
                                                        <option value="<?= $f['id'] ?>"><?= $f['nome'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-danger">Confirmar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buscaInput = document.getElementById('buscaChave');
    const filtroStatus = document.getElementById('filtroStatus');
    const linhas = document.querySelectorAll('.item-chave');

    function filtrar() {
        const termo = buscaInput.value.toLowerCase();
        const status = filtroStatus.value;

        linhas.forEach(linha => {
            const texto = linha.innerText.toLowerCase();
            const statusLinha = linha.getAttribute('data-status');
            
            const matchesBusca = texto.includes(termo);
            const matchesStatus = (status === 'todos' || statusLinha === status);

            if (matchesBusca && matchesStatus) {
                linha.style.display = "";
            } else {
                linha.style.display = "none";
            }
        });
    }

    buscaInput.addEventListener('keyup', filtrar);
    filtroStatus.addEventListener('change', filtrar);
});
</script>

<?php include __DIR__ . '/footer.php'; ?>
