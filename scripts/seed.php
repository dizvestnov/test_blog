<?php

use App\Core\Database;

require_once __DIR__ . '/../vendor/autoload.php';

$pdo = Database::connection();

/**
 * Выполняет SQL файл.
 *
 * @param PDO    $pdo
 * @param string $filePath
 */
function runSqlFile(PDO $pdo, string $filePath): void
{
    if (!file_exists($filePath)) {
        throw new RuntimeException("SQL file {$filePath} not found");
    }

    $sql = file_get_contents($filePath);
    foreach (explode(';', $sql) as $statement) {
        $query = trim($statement);
        if ($query === '') {
            continue;
        }
        $pdo->exec($query);
    }
}

runSqlFile($pdo, __DIR__ . '/../database/schema.sql');

// Очищаем существующие данные (в порядке зависимостей внешних ключей)
echo "Clearing existing data...\n";
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE post_categories');
$pdo->exec('TRUNCATE TABLE posts');
$pdo->exec('TRUNCATE TABLE categories');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

runSqlFile($pdo, __DIR__ . '/../database/seeds.sql');

echo "Seeding completed successfully!\n";
