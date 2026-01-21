# Блог на чистом PHP

Простой, понятный и поддерживаемый веб-сайт блога на чистом PHP (без фреймворков) с использованием MySQL и шаблонизатора Smarty.

## Технологический стек

- PHP 8.1+
- Шаблонизатор Smarty
- База данных MySQL 8
- Docker & Docker Compose
- SCSS для стилей

## Архитектура

Проект реализован с применением принципов **SOLID, KISS, DRY** в упрощенной архитектуре:

- **MVC** - разделение логики, данных и представления
- **Repository Pattern** - для работы с базой данных
- **Service Layer** - для бизнес-логики
- **Smarty Layouts** - наследование шаблонов (extends, blocks, includes)

## Структура проекта

```
src/
├── Controllers/     # Контроллеры
├── Services/        # Бизнес-логика
├── Repositories/    # Работа с БД
├── Models/         # Модели данных
└── Core/           # Router, View, Database, Config

templates/
├── layouts/        # Основной layout
├── pages/          # Страницы
└── includes/       # Переиспользуемые блоки
```

## Установка и запуск

1. **Клонируйте репозиторий или распакуйте проект**

2. **Создайте файл `.env` из примера:**
   ```bash
   cp .env.example .env
   ```

3. **Запустите Docker контейнеры:**
   ```bash
   docker-compose up -d --build
   ```

4. **Дождитесь запуска MySQL (около 10-20 секунд)**

5. **Заполните базу данных тестовыми данными:**
   ```bash
   docker-compose exec app php scripts/seed.php
   ```

6. **Откройте браузер:**
   ```
   http://localhost:8080
   ```

## Использование

- **Главная страница** (`/`) - категории с последними постами
- **Страница категории** (`/category/{id}`) - список постов с сортировкой и пагинацией
- **Страница статьи** (`/post/{id}`) - полный контент и похожие статьи

## Разработка

**Заполнение БД тестовыми данными:**
```bash
docker-compose exec app php scripts/seed.php
```

**Компиляция SCSS:**
```bash
sass scss/main.scss public/css/main.css
```

## Docker команды

```bash
docker-compose up -d          # Запуск
docker-compose down           # Остановка
docker-compose logs -f app    # Логи
```


## Лицензия

Тестовое задание. Решения не используются в коммерческих целях.
