<?php

namespace App\Models;

/**
 * Модель SEO метаданных страницы
 */
class SeoData
{
    public function __construct(
        private string $title,
        private string $description,
        private string $canonical,
        private string $ogType = 'website',
        private ?string $keywords = null,
        private ?string $image = null,
        private ?array $schema = null
    ) {
    }

    /**
     * Получает заголовок страницы
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Получает описание страницы
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Получает canonical URL
     *
     * @return string
     */
    public function getCanonical(): string
    {
        return $this->canonical;
    }

    /**
     * Получает тип Open Graph
     *
     * @return string
     */
    public function getOgType(): string
    {
        return $this->ogType;
    }

    /**
     * Получает ключевые слова
     *
     * @return string|null
     */
    public function getKeywords(): ?string
    {
        return $this->keywords;
    }

    /**
     * Получает URL изображения
     *
     * @return string|null
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Получает структурированные данные Schema.org
     *
     * @return array|null
     */
    public function getSchema(): ?array
    {
        return $this->schema;
    }

    /**
     * Преобразует объект в массив для передачи в шаблон
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'canonical' => $this->canonical,
            'og_type' => $this->ogType,
        ];

        if ($this->keywords !== null) {
            $data['keywords'] = $this->keywords;
        }

        if ($this->image !== null) {
            $data['image'] = $this->image;
        }

        if ($this->schema !== null) {
            $data['schema'] = $this->schema;
        }

        return $data;
    }
}
