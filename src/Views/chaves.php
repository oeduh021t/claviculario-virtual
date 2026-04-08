<?php
// Lógica de salvar (Movemos para o Controller no futuro, mas por enquanto ajustamos aqui)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar_chave'])) {
    $stmt = $pdo->prepare("INSERT INTO chaves (codigo, nome_porta, setor_id) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['codigo'], $_POST['nome_porta'], $_POST['setor_id']]);
    header("Location: /chaves"); exit;
}

$setores = $pdo->query("SELECT * FROM setores ORDER BY nome")->fetchAll();
$chaves = $pdo->query("SELECT c.*, s.nome as setor_nome FROM chaves c JOIN setores s ON c.setor_id = s.id ORDER BY c.nome_porta")->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl mt-4">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Cadastrar Nova Chave</h3></div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Código</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: CH-01" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nome da Porta/Local</label>
                        <input type="text" name="nome_porta" class="form-control" placeholder="Ex: Servidores" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Setor</label>
                        <select name="setor_id" class="form-select" required>
                            <option value="">Selecione...</option>
                            <?php foreach($setores as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= $s['nome'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button name="cadastrar_chave" class="btn btn-success w-100" type="submit">Cadastrar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Cód</th><th>Porta</th><th>Setor</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach($chaves as $c): ?>
                        <tr>
                            <td><?= $c['codigo'] ?></td>
                            <td class="text-muted"><?= $c['nome_porta'] ?></td>
                            <td><?= $c['setor_nome'] ?></td>
                            <td><span class="badge bg-<?= $c['status'] == 'disponivel' ? 'success' : 'danger' ?>"><?= $c['status'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
