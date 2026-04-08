<?php
// public/index.php
require_once __DIR__ . '/../src/Config/config.php'; 
require_once __DIR__ . '/../src/Controllers/ChaveController.php';

$request = $_SERVER['REQUEST_URI'];
$route = strtolower(trim(parse_url($request, PHP_URL_PATH), '/'));

// Instanciamos o Controller principal
$chaveController = new ChaveController($pdo);

// Roteamento
switch ($route) {
    case '':
    case 'dashboard':
        require __DIR__ . '/../src/Views/dashboard.php';
        break;

    case 'setores':
        require __DIR__ . '/../src/Views/setores.php';
        break;

    case 'chaves':
        require __DIR__ . '/../src/Views/chaves.php';
        break;

    case 'funcionarios':
        require __DIR__ . '/../src/Views/funcionarios.php';
        break;

    // --- ROTAS DE AÇÃO (POST) ---

    case 'retirar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $chaveController->processarRetirada($_POST);
            header("Location: /dashboard");
            exit;
        }
        break;

    case 'devolver':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Pegamos o ID da chave via POST para processar a devolução
            $chave_id = $_POST['chave_id'] ?? null;
            if ($chave_id) {
                $chaveController->processarDevolucao($chave_id);
            }
            header("Location: /dashboard");
            exit;
        }
        break;

    case 'relatorios':
        require __DIR__ . '/../src/Views/relatorios.php';
        break;

    default:
        http_response_code(404);
        echo "<h1>404 - Página não encontrada!</h1>";
        break;
}
