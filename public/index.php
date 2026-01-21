<?php

use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';

try {
    $router = new Router();

    $router->add('GET', '/', function () {
        $controller = new HomeController();
        $controller->index();
    });

    $router->add('GET', '/category/{id}', function (array $params) {
        $controller = new CategoryController();
        $query = filter_input_array(INPUT_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: [];
        $controller->show((int) $params['id'], $query);
    });

    $router->add('GET', '/post/{id}', function (array $params) {
        $controller = new PostController();
        $controller->show((int) $params['id']);
    });

    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (\PDOException $e) {
    $errorMessage = $e->getMessage();
    $errorInfo = $e->errorInfo ?? [];
    $sqlState = $errorInfo[0] ?? '';
    
    // Проверяем, что ошибка связана пустой базой
    $isTableMissing = $sqlState === '42S02';
    
    if ($isTableMissing) {
        http_response_code(503);
        error_log('Empty database: ' . $errorMessage);
        echo 'База данных пустая. Выполните команду: docker compose exec app php scripts/seed.php';
    } else {
        http_response_code(500);
        error_log('Database error: ' . $errorMessage);
        echo 'Ошибка подключения к базе данных';
    }
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Application error: ' . $e->getMessage());
    echo 'Внутренняя ошибка сервера';
}
