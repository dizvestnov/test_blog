<?php

namespace App\Controllers;

use App\Core\View;
use App\Services\CategoryService;
use App\Services\SeoService;

/**
 * Контроллер главной страницы
 */
class HomeController
{
    private CategoryService $categoryService;
    private SeoService $seoService;
    private View $view;

    /**
     * @param CategoryService|null $categoryService Сервис для работы с категориями
     * @param SeoService|null      $seoService      Сервис для создания SEO данных
     * @param View|null            $view             Объект для рендеринга шаблонов
     */
    public function __construct(
        ?CategoryService $categoryService = null,
        ?SeoService $seoService = null,
        ?View $view = null
    ) {
        $this->categoryService = $categoryService ?? new CategoryService();
        $this->seoService = $seoService ?? new SeoService();
        $this->view = $view ?? new View();
    }

    /**
     * Отображает главную страницу с категориями и последними постами
     *
     * @return void
     */
    public function index(): void
    {
        $categoriesData = $this->categoryService->getCategoriesWithLatestPosts(3);
        
        $this->view->render('pages/home.tpl', [
            'categoriesData' => $categoriesData,
            'seo' => $this->seoService->create(self::class)->toArray()
        ]);
    }
}
