<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
    $stmt = $pdo->prepare("INSERT INTO funcionarios (nome, setor_id) VALUES (?, ?)");
    $stmt->execute([$_POST['nome'], $_POST['setor_id']]);
    header("Location: /funcionarios"); exit;
}

$setores = $pdo->query("SELECT * FROM setores ORDER BY nome")->fetchAll();
$funcionarios = $pdo->query("SELECT f.*, s.nome as setor_nome FROM funcionarios f JOIN setores s ON f.setor_id = s.id ORDER BY f.nome")->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl mt-4">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Cadastro de Funcionários</h3></div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" name="nome" class="form-control" placeholder="Digite o nome..." required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Setor</label>
                        <select name="setor_id" class="form-select" required>
                            <option value="">Selecione o Setor...</option>
                            <?php foreach($setores as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= $s['nome'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button name="cadastrar" class="btn btn-primary w-100">Cadastrar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Nome</th><th>Setor</th></tr></thead>
                    <tbody>
                        <?php foreach($funcionarios as $f): ?>
                        <tr>
                            <td><?= $f['nome'] ?></td>
                            <td class="text-secondary"><?= $f['setor_nome'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
