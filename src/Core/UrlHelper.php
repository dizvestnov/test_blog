<?php

namespace App\Core;

/**
 * Вспомогательный класс для работы с URL
 */
class UrlHelper
{
    /**
     * Получает базовый URL сайта
     *
     * @return string
     */
    public static function getBaseUrl(): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $protocol . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
}
