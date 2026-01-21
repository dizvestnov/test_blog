INSERT INTO categories (name, description) VALUES
('Category 1', 'Описание категории 1'),
('Category 2', 'Описание категории 2'),
('Category 3', 'Описание категории 3'),
('Category 4', 'Описание категории 4');

INSERT INTO posts (title, description, content, image, views_count, created_at) VALUES
('Lorem ipsum dolor sit amet 1', 'Краткое описание 1', 'Текст статьи 1', 'https://picsum.photos/800/600?random=1', 10, NOW() - INTERVAL 3 DAY),
('Lorem ipsum dolor sit amet 2', 'Краткое описание 2', 'Текст статьи 2', 'https://picsum.photos/800/600?random=2', 25, NOW() - INTERVAL 2 DAY),
('Lorem ipsum dolor sit amet 3', 'Краткое описание 3', 'Текст статьи 3', 'https://picsum.photos/800/600?random=3', 5, NOW() - INTERVAL 1 DAY),
('Lorem ipsum dolor sit amet 4', 'Краткое описание 4', 'Текст статьи 4', 'https://picsum.photos/800/600?random=4', 15, NOW() - INTERVAL 4 DAY),
('Lorem ipsum dolor sit amet 5', 'Краткое описание 5', 'Текст статьи 5', 'https://picsum.photos/800/600?random=5', 30, NOW() - INTERVAL 5 DAY),
('Lorem ipsum dolor sit amet 6', 'Краткое описание 6', 'Текст статьи 6', 'https://picsum.photos/800/600?random=6', 7, NOW() - INTERVAL 6 DAY),
('Lorem ipsum dolor sit amet 7', 'Краткое описание 7', 'Текст статьи 7', 'https://picsum.photos/800/600?random=7', 18, NOW() - INTERVAL 7 DAY),
('Lorem ipsum dolor sit amet 8', 'Краткое описание 8', 'Текст статьи 8', 'https://picsum.photos/800/600?random=8', 2, NOW() - INTERVAL 8 DAY),
('Lorem ipsum dolor sit amet 9', 'Краткое описание 9', 'Текст статьи 9', 'https://picsum.photos/800/600?random=9', 12, NOW() - INTERVAL 9 DAY),
('Lorem ipsum dolor sit amet 10', 'Краткое описание 10', 'Текст статьи 10', 'https://picsum.photos/800/600?random=10', 22, NOW() - INTERVAL 10 DAY),
('Lorem ipsum dolor sit amet 11', 'Краткое описание 11', 'Текст статьи 11', 'https://picsum.photos/800/600?random=11', 8, NOW() - INTERVAL 11 DAY),
('Lorem ipsum dolor sit amet 12', 'Краткое описание 12', 'Текст статьи 12', 'https://picsum.photos/800/600?random=12', 35, NOW() - INTERVAL 12 DAY),
('Lorem ipsum dolor sit amet 13', 'Краткое описание 13', 'Текст статьи 13', 'https://picsum.photos/800/600?random=13', 14, NOW() - INTERVAL 13 DAY),
('Lorem ipsum dolor sit amet 14', 'Краткое описание 14', 'Текст статьи 14', 'https://picsum.photos/800/600?random=14', 19, NOW() - INTERVAL 14 DAY),
('Lorem ipsum dolor sit amet 15', 'Краткое описание 15', 'Текст статьи 15', 'https://picsum.photos/800/600?random=15', 6, NOW() - INTERVAL 15 DAY),
('Lorem ipsum dolor sit amet 16', 'Краткое описание 16', 'Текст статьи 16', 'https://picsum.photos/800/600?random=16', 28, NOW() - INTERVAL 16 DAY),
('Lorem ipsum dolor sit amet 17', 'Краткое описание 17', 'Текст статьи 17', 'https://picsum.photos/800/600?random=17', 11, NOW() - INTERVAL 17 DAY),
('Lorem ipsum dolor sit amet 18', 'Краткое описание 18', 'Текст статьи 18', 'https://picsum.photos/800/600?random=18', 33, NOW() - INTERVAL 18 DAY),
('Lorem ipsum dolor sit amet 19', 'Краткое описание 19', 'Текст статьи 19', 'https://picsum.photos/800/600?random=19', 9, NOW() - INTERVAL 19 DAY),
('Lorem ipsum dolor sit amet 20', 'Краткое описание 20', 'Текст статьи 20', 'https://picsum.photos/800/600?random=20', 16, NOW() - INTERVAL 20 DAY);

INSERT INTO post_categories (post_id, category_id) VALUES
(1, 1), (2, 1), (3, 1),
(4, 2), (5, 2), (6, 2),
(7, 3), (8, 3),
(1, 4), (5, 4), (6, 4),
(9, 1), (10, 1), (11, 1),
(12, 2), (13, 2), (14, 2),
(15, 3), (16, 3), (17, 3),
(18, 4), (19, 4), (20, 4);
