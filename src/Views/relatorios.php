<?php
// src/Views/relatorios.php

// O $pdo e o $chaveController já foram instanciados pelo public/index.php
$historico = $chaveController->obterHistoricoCompleto();

include __DIR__ . '/header.php';
?>

<div class="page-wrapper">
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">Relatório de Movimentação</h2>
                    <div class="text-muted mt-1">Histórico completo de retiradas e devoluções</div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <button type="button" class="btn btn-primary" onclick="javascript:window.print();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" /><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" /><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" /></svg>
                        Imprimir Relatório
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter table-mobile-md card-table">
                        <thead>
                            <tr>
                                <th>Chave / Código</th>
                                <th>Funcionário / Setor</th>
                                <th>Data de Retirada</th>
                                <th>Data de Devolução</th>
                                <th class="w-1">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historico as $h): ?>
                            <tr>
                                <td data-label="Chave">
                                    <div class="font-weight-medium"><?= $h['nome_porta'] ?></div>
                                    <div class="text-muted"><?= $h['codigo'] ?></div>
                                </td>
                                <td data-label="Funcionário">
                                    <div><?= $h['func_nome'] ?></div>
                                    <div class="text-muted small"><?= $h['setor_nome'] ?></div>
                                </td>
                                <td data-label="Retirada">
                                    <?= date('d/m/Y H:i', strtotime($h['data_retirada'])) ?>
                                </td>
                                <td data-label="Devolução">
                                    <?= $h['data_devolucao'] ? date('d/m/Y H:i', strtotime($h['data_devolucao'])) : '<span class="text-danger">Aguardando...</span>' ?>
                                </td>
                                <td>
                                    <?php if ($h['data_devolucao']): ?>
                                        <span class="badge bg-success">Finalizado</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Em Aberto</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
