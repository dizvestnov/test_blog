<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Post;
use PDO;

/**
 * Репозиторий для работы с постами
 */
class PostRepository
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
     * Получает пост по идентификатору
     *
     * @param int $id Идентификатор поста
     * @return Post|null
     */
    public function find(int $id): ?Post
    {
        $stmt = $this->connection->prepare('SELECT * FROM posts WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $categoryIds = $this->getCategoryIdsForPosts([$row['id']])[$row['id']] ?? [];

        return $this->mapToPost($row, $categoryIds);
    }

    /**
     * Получает посты категории с пагинацией и сортировкой
     *
     * @param int    $categoryId Идентификатор категории
     * @param string $orderBy    Допустимые значения: created_at DESC, views_count DESC
     * @param int    $limit      Количество постов
     * @param int    $offset     Смещение
     * @return Post[]
     */
    public function findByCategory(int $categoryId, string $orderBy, int $limit, int $offset): array
    {
        $allowed = ['created_at DESC', 'views_count DESC'];
        if (!in_array($orderBy, $allowed, true)) {
            $orderBy = 'created_at DESC';
        }

        $sql = "
            SELECT p.*
            FROM posts p
            JOIN post_categories pc ON pc.post_id = p.id
            WHERE pc.category_id = :categoryId
            ORDER BY {$orderBy}
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue('categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $ids = array_column($rows, 'id');
        $categoryMap = $this->getCategoryIdsForPosts($ids);

        return array_map(
            function (array $row) use ($categoryMap) {
                $categories = $categoryMap[$row['id']] ?? [];
                return $this->mapToPost($row, $categories);
            },
            $rows
        );
    }

    /**
     * Считает количество постов в категории
     *
     * @param int $categoryId Идентификатор категории
     * @return int
     */
    public function countByCategory(int $categoryId): int
    {
        $stmt = $this->connection->prepare('SELECT COUNT(*) FROM post_categories WHERE category_id = :categoryId');
        $stmt->execute(['categoryId' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Получает последние посты категории
     *
     * @param int $categoryId Идентификатор категории
     * @param int $limit      Максимальное количество постов
     * @return Post[]
     */
    public function getLatestByCategory(int $categoryId, int $limit): array
    {
        return $this->findByCategory($categoryId, 'created_at DESC', $limit, 0);
    }

    /**
     * Получает последние посты для нескольких категорий одним запросом
     * Использует оконные функции MySQL 8.0+ для эффективного ограничения постов на категорию
     *
     * @param int[] $categoryIds Массив идентификаторов категорий
     * @param int   $limit       Максимальное количество постов на категорию
     * @return array<int, Post[]> Ассоциативный массив, где ключ - ID категории, значение - массив постов
     */
    public function getLatestByCategories(array $categoryIds, int $limit): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = [];
        $params = [];
        foreach ($categoryIds as $i => $categoryId) {
            $paramName = ':category_id_' . $i;
            $placeholders[] = $paramName;
            $params[$paramName] = (int) $categoryId;
        }
        $placeholdersStr = implode(',', $placeholders);
        
        $sql = "
            WITH ranked_posts AS (
                SELECT p.*, pc.category_id,
                       ROW_NUMBER() OVER (PARTITION BY pc.category_id ORDER BY p.created_at DESC) as rn
                FROM posts p
                JOIN post_categories pc ON pc.post_id = p.id
                WHERE pc.category_id IN ({$placeholdersStr})
            )
            SELECT *
            FROM ranked_posts
            WHERE rn <= :limit
            ORDER BY category_id, created_at DESC
        ";

        $stmt = $this->connection->prepare($sql);
        foreach ($params as $paramName => $value) {
            $stmt->bindValue($paramName, $value, PDO::PARAM_INT);
        }
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $rows = $stmt->fetchAll();
        
        if (empty($rows)) {
            return [];
        }
        
        $postIds = array_unique(array_column($rows, 'id'));
        $categoryMap = $this->getCategoryIdsForPosts($postIds);
        
        $result = [];
        foreach ($rows as $row) {
            $categoryId = (int) $row['category_id'];
            
            if (!isset($result[$categoryId])) {
                $result[$categoryId] = [];
            }
            
            $postId = (int) $row['id'];
            $categories = $categoryMap[$postId] ?? [];
            $result[$categoryId][] = $this->mapToPost($row, $categories);
        }
        
        return $result;
    }

    /**
     * Получает похожие посты из той же категории
     *
     * @param int $categoryId    Идентификатор категории
     * @param int $excludePostId Идентификатор поста, который нужно исключить
     * @param int $limit         Максимальное количество постов
     * @return Post[]
     */
    public function findSimilarByCategory(int $categoryId, int $excludePostId, int $limit): array
    {
        $sql = "
            SELECT p.*
            FROM posts p
            JOIN post_categories pc ON pc.post_id = p.id
            WHERE pc.category_id = :categoryId
              AND p.id != :excludeId
            ORDER BY p.created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue('categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('excludeId', $excludePostId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $ids = array_column($rows, 'id');
        $categoryMap = $this->getCategoryIdsForPosts($ids);

        return array_map(
            function (array $row) use ($categoryMap) {
                $categories = $categoryMap[$row['id']] ?? [];
                return $this->mapToPost($row, $categories);
            },
            $rows
        );
    }

    /**
     * Увеличивает счетчик просмотров поста
     *
     * @param int $postId Идентификатор поста
     * @return void
     */
    public function incrementViews(int $postId): void
    {
        $stmt = $this->connection->prepare('UPDATE posts SET views_count = views_count + 1 WHERE id = :id');
        $stmt->execute(['id' => $postId]);
    }

    /**
     * Получает идентификаторы категорий для списка постов
     *
     * @param array<int, int|string> $postIds Массив идентификаторов постов
     * @return array<int, int[]> Ассоциативный массив, где ключ - ID поста, значение - массив ID категорий
     */
    private function getCategoryIdsForPosts(array $postIds): array
    {
        if (!$postIds) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($postIds), '?'));
        $stmt = $this->connection->prepare(
            "SELECT post_id, category_id FROM post_categories WHERE post_id IN ({$placeholders})"
        );
        foreach ($postIds as $i => $id) {
            $stmt->bindValue($i + 1, (int) $id, PDO::PARAM_INT);
        }
        $stmt->execute();

        $map = [];
        while ($row = $stmt->fetch()) {
            $postId = (int) $row['post_id'];
            $map[$postId][] = (int) $row['category_id'];
        }

        return $map;
    }

    /**
     * Преобразует массив данных из БД в объект Post
     *
     * @param array<string, mixed> $row         Массив данных поста из базы данных
     * @param int[]                $categoryIds Массив идентификаторов категорий
     * @return Post Объект поста
     */
    private function mapToPost(array $row, array $categoryIds): Post
    {
        return new Post(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            $row['content'],
            $row['image'],
            (int) $row['views_count'],
            $row['created_at'],
            $categoryIds
        );
    }
}
