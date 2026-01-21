<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Класс для подключения к базе данных через PDO
 */
class Database
{
    private static ?PDO $connection = null;

    /**
     * Возвращает экземпляр PDO для подключения к базе данных
     *
     * @return PDO
     */
    public static function connection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $config = Config::get('database');

        $dsn = sprintf(
            '%s:host=%s;port=%d;dbname=%s;charset=%s',
            $config['driver'],
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        try {
            self::$connection = new PDO($dsn, $config['username'], $config['password'], $config['options']);
        } catch (PDOException $exception) {
            throw $exception;
        }

        return self::$connection;
    }
}
