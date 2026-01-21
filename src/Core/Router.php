<?php

namespace App\Core;

/**
 * Роутер для обработки HTTP запросов
 */
class Router
{
    /**
     * @var array<string, array<int, array{pattern:string, handler:callable}>>
     */
    private array $routes = [];

    /**
     * Регистрирует маршрут
     *
     * @param string   $method  HTTP метод
     * @param string   $path    Путь с плейсхолдерами
     * @param callable $handler Обработчик
     * @return void
     */
    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[strtoupper($method)][] = [
            'pattern' => $this->convertPathToRegex($path),
            'handler' => $handler,
        ];
    }

    /**
     * Выполняет поиск и вызов обработчика
     *
     * @param string $method HTTP метод
     * @param string $uri    URI запроса
     * @return void
     */
    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter(
                    $matches,
                    static fn($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                call_user_func($route['handler'], $params);
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    /**
     * Конвертирует путь с плейсхолдерами в регулярное выражение
     *
     * @param string $path Путь с плейсхолдерами
     * @return string
     */
    private function convertPathToRegex(string $path): string
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}
