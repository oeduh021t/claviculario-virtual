<?php
// REMOVEMOS o include 'config.php' pois o roteador já carregou.

// Lógica para Salvar Setor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar_setor'])) {
    $stmt = $pdo->prepare("INSERT INTO setores (nome) VALUES (?)");
    $stmt->execute([$_POST['nome']]);
    header("Location: /setores");
    exit;
}

// Busca os setores
$setores = $pdo->query("SELECT * FROM setores ORDER BY nome ASC")->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="page-wrapper">
    <div class="container-xl mt-4">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Cadastro de Setores</h3>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" name="nome" class="form-control" placeholder="Ex: Financeiro, TI, Manutenção..." required>
                    </div>
                    <div class="col-md-2">
                        <button name="cadastrar_setor" class="btn btn-primary w-100" type="submit">
                            Adicionar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome do Setor</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($setores as $s): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td class="text-muted"><?= $s['nome'] ?></td>
                            <td>
                                </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
