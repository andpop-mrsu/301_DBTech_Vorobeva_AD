PRAGMA foreign_keys = ON;

INSERT INTO users (email, name, gender) VALUES 
('my_email@example.com', 'Мое Имя', 'М'),
('neighbor1@mail.ru', 'Сосед 1', 'М'),
('neighbor2@mail.ru', 'Сосед 2', 'Ж'),
('neighbor3@mail.ru', 'Сосед 3', 'М'),
('neighbor4@mail.ru', 'Сосед 4', 'Ж');

INSERT INTO movies (title, release_year, genre) VALUES 
('Интерстеллар', 2014, 'Фантастика'),
('Отель Гранд Будапешт', 2014, 'Комедия'),
('Молчание ягнят', 1991, 'Триллер');

INSERT INTO reviews (user_id, movie_id, rating, review_text) VALUES 
(
    (SELECT user_id FROM users WHERE email = 'my_email@example.com'),
    (SELECT movie_id FROM movies WHERE title = 'Интерстеллар'),
    5, 'Мой любимый фильм!'
),
(
    (SELECT user_id FROM users WHERE email = 'my_email@example.com'),
    (SELECT movie_id FROM movies WHERE title = 'Отель Гранд Будапешт'),
    4, 'Очень стильно и смешно.'
),
(
    (SELECT user_id FROM users WHERE email = 'my_email@example.com'),
    (SELECT movie_id FROM movies WHERE title = 'Молчание ягнят'),
    5, 'Держит в напряжении до конца.'
);