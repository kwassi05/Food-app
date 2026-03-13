<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Model/Food.php';
require_once __DIR__ . '/../src/Repository/FoodRepository.php';
require_once __DIR__ . '/../src/Controller/FoodController.php';

use App\Controller\FoodController;

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = trim((string) $uri, '/');
$segments = array_values(array_filter(explode('/', $path)));

try {
    if (($segments[0] ?? '') !== 'foods') {
        header('Location: /foods');
        exit;
    }

    $controller = new FoodController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $segments[1] ?? null;

        if ($action === 'store') {
            $controller->store();
            exit;
        }

        throw new RuntimeException('Action POST inconnue');
    }

    if (isset($segments[1]) && ctype_digit($segments[1])) {
        $id = (int) $segments[1];
        $action = $segments[2] ?? null;

        if ($action === 'delete') {
            $controller->delete($id);
            exit;
        }

        $controller->show($id);
        exit;
    }

    $action = $segments[1] ?? null;

    if ($action === null) {
        $controller->index();
        exit;
    }

    if ($action === 'create') {
        $controller->create();
        exit;
    }

    throw new RuntimeException('Page non trouvée');
} catch (Throwable $e) {
    http_response_code(404);
    echo '❌ 404 - ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
