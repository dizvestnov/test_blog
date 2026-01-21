<?php

namespace App\Controllers;

use App\Core\View;
use App\Services\CategoryService;
use App\Services\PostService;
use App\Services\SeoService;

/**
 * Контроллер страницы категории
 */
class CategoryController
{
    private CategoryService $categoryService;
    private PostService $postService;
    private SeoService $seoService;
    private View $view;

    /**
     * @param CategoryService|null $categoryService Сервис для работы с категориями
     * @param PostService|null     $postService     Сервис для работы с постами
     * @param SeoService|null      $seoService      Сервис для создания SEO данных
     * @param View|null            $view             Объект для рендеринга шаблонов
     */
    public function __construct(
        ?CategoryService $categoryService = null,
        ?PostService $postService = null,
        ?SeoService $seoService = null,
        ?View $view = null
    ) {
        $this->categoryService = $categoryService ?? new CategoryService();
        $this->postService = $postService ?? new PostService();
        $this->seoService = $seoService ?? new SeoService();
        $this->view = $view ?? new View();
    }

    /**
     * Отображает страницу категории с постами, сортировкой и пагинацией
     *
     * @param int   $id    Идентификатор категории
     * @param array $query GET параметры (sort, page, perPage)
     * 
     * @return void
     */
    public function show(int $id, array $query): void
    {
        if ($id <= 0) {
            http_response_code(404);
            echo 'Category not found';
            return;
        }

        $category = $this->categoryService->getCategory($id);
        if (!$category) {
            http_response_code(404);
            echo 'Category not found';
            return;
        }

        $sortBy = isset($query['sort']) && is_string($query['sort']) && in_array($query['sort'], ['date', 'views'], true)
            ? $query['sort']
            : 'date';
        $page = max(1, (int) ($query['page'] ?? 1));
        $perPage = max(1, min(100, (int) ($query['perPage'] ?? 4)));
        
        $result = $this->postService->getByCategory($id, $sortBy, $page, $perPage);
        
        $this->view->render('pages/category.tpl', [
            'category' => $category,
            'posts' => $result['posts'],
            'total' => $result['total'],
            'currentPage' => $result['page'],
            'perPage' => $result['perPage'],
            'sortBy' => $sortBy,
            'seo' => $this->seoService->create(self::class, $category, $page)->toArray()
        ]);
    }
}
