<?php

namespace App\Controllers;

use App\Core\View;
use App\Services\PostService;
use App\Services\SeoService;

/**
 * Контроллер страницы поста
 */
class PostController
{
    private PostService $postService;
    private SeoService $seoService;
    private View $view;

    /**
     * @param PostService|null $postService Сервис для работы с постами
     * @param SeoService|null  $seoService Сервис для создания SEO данных
     * @param View|null        $view       Объект для рендеринга шаблонов
     */
    public function __construct(
        ?PostService $postService = null,
        ?SeoService $seoService = null,
        ?View $view = null
    ) {
        $this->postService = $postService ?? new PostService();
        $this->seoService = $seoService ?? new SeoService();
        $this->view = $view ?? new View();
    }

    /**
     * Отображает страницу поста с контентом и похожими постами
     *
     * @param int $id Идентификатор поста
     * 
     * @return void
     */
    public function show(int $id): void
    {
        if ($id <= 0) {
            http_response_code(404);
            echo 'Post not found';
            return;
        }

        $post = $this->postService->getPost($id);
        if (!$post) {
            http_response_code(404);
            echo 'Post not found';
            return;
        }

        $this->postService->incrementViews($post->getId());
        
        $this->view->render('pages/post.tpl', [
            'post' => $post,
            'similarPosts' => $this->postService->getSimilarPosts($post),
            'seo' => $this->seoService->create(self::class, $post)->toArray()
        ]);
    }
}
