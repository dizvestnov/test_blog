<?php

namespace App\Services;

use App\Core\UrlHelper;
use App\Models\Category;
use App\Models\Post;
use App\Models\SeoData;
use ReflectionClass;

/**
 * Сервис для создания SEO данных с использованием паттерна Strategy
 */
class SeoService
{
    /**
     * @var array<string, callable> Стратегии создания SEO для разных типов страниц
     */
    private array $strategies;

    /**
     * Инициализирует стратегии генерации SEO
     */
    public function __construct()
    {
        $this->strategies = $this->getStrategies();
    }

    /**
     * Возвращает массив стратегий для генерации SEO данных
     *
     * @return array<string, callable>
     */
    private function getStrategies(): array
    {
        $getImageUrl = fn(?string $image, string $baseUrl): ?string => (
            !$image ? null : (
                (strncmp($image, 'http://', 7) === 0 || strncmp($image, 'https://', 8) === 0)
                    ? $image
                    : $baseUrl . '/' . ltrim($image, '/')
            )
        );

        return [
            'home' => function(): SeoData {
                $baseUrl = UrlHelper::getBaseUrl();
                return new SeoData(
                    title: 'Blogy - Technology and Development Blog',
                    description: 'Technology, development and programming blog. Useful articles and materials for developers.',
                    canonical: $baseUrl . '/',
                    ogType: 'website',
                    schema: [
                        '@context' => 'https://schema.org',
                        '@type' => 'Blog',
                        'name' => 'Blogy',
                        'description' => 'Technology, development and programming blog',
                        'url' => $baseUrl . '/',
                    ]
                );
            },

            'category' => function(Category $category, int $page = 1): SeoData {
                $baseUrl = UrlHelper::getBaseUrl();
                $canonical = $baseUrl . '/category/' . $category->getId();
                if ($page > 1) {
                    $canonical .= '?page=' . $page;
                }

                $description = $category->getDescription()
                    ?: 'Articles in category ' . $category->getName() . '. Useful materials for developers.';

                return new SeoData(
                    title: $category->getName() . ' - Blogy',
                    description: $description,
                    canonical: $canonical,
                    ogType: 'website',
                    keywords: $category->getName() . ', articles, blog, development',
                    schema: [
                        '@context' => 'https://schema.org',
                        '@type' => 'CollectionPage',
                        'name' => $category->getName(),
                        'description' => $description,
                        'url' => $canonical,
                    ]
                );
            },

            'post' => function(Post $post) use ($getImageUrl): SeoData {
                $baseUrl = UrlHelper::getBaseUrl();
                $canonical = $baseUrl . '/post/' . $post->getId();
                $imageUrl = $getImageUrl($post->getImage(), $baseUrl);
                $description = $post->getDescription()
                    ?: mb_substr(strip_tags($post->getContent()), 0, 160) . '...';

                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BlogPosting',
                    'headline' => $post->getTitle(),
                    'description' => $description,
                    'datePublished' => $post->getCreatedAt(),
                    'author' => [
                        '@type' => 'Organization',
                        'name' => 'Blogy',
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Blogy',
                    ],
                    'mainEntityOfPage' => [
                        '@type' => 'WebPage',
                        '@id' => $canonical,
                    ],
                    'url' => $canonical,
                ];

                if ($imageUrl) {
                    $schema['image'] = $imageUrl;
                }

                return new SeoData(
                    title: $post->getTitle() . ' - Blogy',
                    description: $description,
                    canonical: $canonical,
                    ogType: 'article',
                    keywords: $post->getTitle() . ', article, blog',
                    image: $imageUrl,
                    schema: $schema
                );
            },
        ];
    }

    /**
     * Создает SEO данные на основе имени контроллера
     *
     * @param string $controllerName Имя контроллера (например "HomeController")
     * @param mixed  ...$args        Аргументы для стратегии
     * @return SeoData
     */
    public function create(string $controllerName, ...$args): SeoData
    {
        $pageType = $this->getPageTypeFromController($controllerName);
        return $this->strategies[$pageType](...$args);
    }

    /**
     * Определяет тип страницы по имени контроллера через рефлексию
     *
     * @param string $controllerName Полное имя класса контроллера
     * @return string
     */
    private function getPageTypeFromController(string $controllerName): string
    {
        $reflection = new ReflectionClass($controllerName);
        $shortName = $reflection->getShortName();

        $pageType = strtolower(str_replace('Controller', '', $shortName));

        if (!isset($this->strategies[$pageType])) {
            throw new \InvalidArgumentException("Unknown controller: {$controllerName}");
        }

        return $pageType;
    }

}
