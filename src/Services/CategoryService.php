<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use App\Repositories\CategoryRepository;

/**
 * Сервис для работы с категориями
 */
class CategoryService
{
    /**
     * @param CategoryRepository $categoryRepository Репозиторий для работы с категориями
     * @param PostService        $postService        Сервис для работы с постами
     */
    public function __construct(
        private CategoryRepository $categoryRepository = new CategoryRepository(),
        private PostService $postService = new PostService()
    ) {
    }

    /**
     * Получает категории, в которых есть посты
     *
     * @return Category[]
     */
    public function getCategoriesWithPosts(): array
    {
        return $this->categoryRepository->getCategoriesWithPosts();
    }

    /**
     * Получает категорию по идентификатору
     *
     * @param int $id Идентификатор категории
     * @return Category|null
     */
    public function getCategory(int $id): ?Category
    {
        return $this->categoryRepository->find($id);
    }

    /**
     * Получает категории с последними постами
     *
     * @param int $postsPerCategory Количество постов на категорию
     * @return array<int, array{category: Category, posts: Post[]}>
     */
    public function getCategoriesWithLatestPosts(int $postsPerCategory = 3): array
    {
        $categories = $this->categoryRepository->getCategoriesWithPosts();
        
        if (empty($categories)) {
            return [];
        }
        
        $categoryIds = array_map(fn(Category $category) => $category->getId(), $categories);
        $postsByCategory = $this->postService->getLatestByCategories($categoryIds, $postsPerCategory);
        
        return array_map(
            function (Category $category) use ($postsByCategory) {
                return [
                    'category' => $category,
                    'posts' => $postsByCategory[$category->getId()] ?? []
                ];
            },
            $categories
        );
    }
}
