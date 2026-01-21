<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\PostRepository;

/**
 * Сервис для работы с постами
 */
class PostService
{
    /**
     * @param PostRepository $postRepository Репозиторий для работы с постами
     */
    public function __construct(
        private PostRepository $postRepository = new PostRepository()
    ) {
    }

    /**
     * Получает пост по идентификатору
     *
     * @param int $id
     * @return Post|null
     */
    public function getPost(int $id): ?Post
    {
        return $this->postRepository->find($id);
    }

    /**
     * Получает посты категории с пагинацией и сортировкой
     *
     * @param int    $categoryId Идентификатор категории
     * @param string $sortBy     Тип сортировки: 'date' или 'views'
     * @param int    $page       Номер страницы
     * @param int    $perPage    Количество постов на странице
     * 
     * @return array{posts: Post[], total: int, page: int, perPage: int}
     */
    public function getByCategory(int $categoryId, string $sortBy, int $page, int $perPage): array
    {
        $orderBy = match($sortBy) {
            'views' => 'views_count DESC',
            default => 'created_at DESC'
        };
        
        $offset = ($page - 1) * $perPage;
        $posts = $this->postRepository->findByCategory($categoryId, $orderBy, $perPage, $offset);
        $total = $this->postRepository->countByCategory($categoryId);

        return [
            'posts' => $posts,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
        ];
    }

    /**
     * Получает последние посты категории
     *
     * @param int $categoryId Идентификатор категории
     * @param int $limit      Максимальное количество постов
     * 
     * @return Post[]
     */
    public function getLatestByCategory(int $categoryId, int $limit): array
    {
        return $this->postRepository->getLatestByCategory($categoryId, $limit);
    }

    /**
     * Получает последние посты для нескольких категорий одним запросом
     *
     * @param int[] $categoryIds Массив идентификаторов категорий
     * @param int   $limit       Максимальное количество постов на категорию
     * 
     * @return array<int, Post[]> Ассоциативный массив, где ключ - ID категории, значение - массив постов
     */
    public function getLatestByCategories(array $categoryIds, int $limit): array
    {
        return $this->postRepository->getLatestByCategories($categoryIds, $limit);
    }

    /**
     * Получает похожие посты из той же категории
     *
     * @param int $categoryId    Идентификатор категории
     * @param int $excludePostId Идентификатор поста, который нужно исключить
     * @param int $limit         Максимальное количество постов
     * 
     * @return Post[]
     */
    public function getSimilarByCategory(int $categoryId, int $excludePostId, int $limit): array
    {
        return $this->postRepository->findSimilarByCategory($categoryId, $excludePostId, $limit);
    }

    /**
     * Увеличивает счетчик просмотров поста
     *
     * @param int $postId Идентификатор поста
     * @return void
     */
    public function incrementViews(int $postId): void
    {
        $this->postRepository->incrementViews($postId);
    }

    /**
     * Получает похожие посты для поста
     *
     * @param Post $post Пост
     * @param int  $limit Максимальное количество постов
     * @return Post[]
     */
    public function getSimilarPosts(Post $post, int $limit = 3): array
    {
        $categoryIds = $post->getCategoryIds();
        if (empty($categoryIds)) {
            return [];
        }

        return $this->postRepository->findSimilarByCategory($categoryIds[0], $post->getId(), $limit);
    }
}
