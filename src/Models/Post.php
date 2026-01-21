<?php

namespace App\Models;

/**
 * Модель поста
 */
class Post
{
    /**
     * @param int           $id           Идентификатор поста
     * @param string        $title        Заголовок поста
     * @param string|null   $description  Краткое описание поста
     * @param string        $content      Полное содержимое поста
     * @param string|null   $image        Путь к изображению поста
     * @param int           $viewsCount   Количество просмотров
     * @param string        $createdAt    Дата создания в формате DATETIME
     * @param int[]         $categoryIds  Массив идентификаторов категорий
     */
    public function __construct(
        private int $id,
        private string $title,
        private ?string $description,
        private string $content,
        private ?string $image,
        private int $viewsCount,
        private string $createdAt,
        /**
         * @var int[]
         */
        private array $categoryIds = []
    ) {
    }

    /**
     * Возвращает идентификатор поста
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Возвращает заголовок поста
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Возвращает краткое описание поста
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Возвращает полное содержимое поста
     *
     * @return string
     */
    public function getContent(): string
    {
        return $this->content;
    }

    /**
     * Возвращает путь к изображению поста
     *
     * @return string|null
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Возвращает количество просмотров поста
     *
     * @return int
     */
    public function getViewsCount(): int
    {
        return $this->viewsCount;
    }

    /**
     * Возвращает дату создания поста
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    /**
     * Возвращает массив идентификаторов категорий поста
     *
     * @return int[]
     */
    public function getCategoryIds(): array
    {
        return $this->categoryIds;
    }
}
