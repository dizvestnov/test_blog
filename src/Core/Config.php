<?php

namespace App\Core;

use InvalidArgumentException;

/**
 * Класс для загрузки конфигурации приложения
 */
class Config
{
    /**
     * @var array<string, array>
     */
    private static array $cache = [];

    /**
     * Загружает конфигурацию по имени файла
     *
     * @param string $name Имя файла без расширения
     * @return array<string, mixed>
     */
    public static function get(string $name): array
    {
        if (isset(self::$cache[$name])) {
            return self::$cache[$name];
        }

        $path = __DIR__ . "/../../config/{$name}.php";
        if (!file_exists($path)) {
            throw new InvalidArgumentException("Config file {$name} not found.");
        }

        /** @var array<string, mixed> $config */
        $config = require $path;
        self::$cache[$name] = $config;

        return $config;
    }
}
