<?php

namespace App\Models;

/**
 * Модель категории
 */
class Category
{
    /**
     * @param int         $id          Идентификатор категории
     * @param string      $name        Название категории
     * @param string|null $description Описание категории
     * @param string      $createdAt   Дата создания в формате DATETIME
     */
    public function __construct(
        private int $id,
        private string $name,
        private ?string $description,
        private string $createdAt
    ) {
    }

    /**
     * Возвращает идентификатор категории
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Возвращает название категории
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Возвращает описание категории
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Возвращает дату создания категории
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}
