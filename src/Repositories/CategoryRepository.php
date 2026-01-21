<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Category;
use PDO;

/**
 * Репозиторий для работы с категориями
 */
class CategoryRepository
{
    private PDO $connection;

    /**
     * @param PDO|null $connection Подключение к базе данных. Если не указано, используется подключение по умолчанию
     */
    public function __construct(?PDO $connection = null)
    {
        $this->connection = $connection ?? Database::connection();
    }

    /**
     * Получает категории, в которых есть посты
     *
     * @return Category[]
     */
    public function getCategoriesWithPosts(): array
    {
        $sql = "
            SELECT c.*
            FROM categories c
            WHERE EXISTS (
                SELECT 1 FROM post_categories pc WHERE pc.category_id = c.id
            )
            ORDER BY c.created_at DESC
        ";

        $stmt = $this->connection->query($sql);
        $rows = $stmt->fetchAll();

        return array_map(
            static fn(array $row) => new Category(
                (int) $row['id'],
                $row['name'],
                $row['description'],
                $row['created_at']
            ),
            $rows
        );
    }

    /**
     * Получает категорию по идентификатору
     *
     * @param int $id Идентификатор категории
     * @return Category|null
     */
    public function find(int $id): ?Category
    {
        $stmt = $this->connection->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Category(
            (int) $row['id'],
            $row['name'],
            $row['description'],
            $row['created_at']
        );
    }
}
