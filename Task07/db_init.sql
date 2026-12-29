-- Включаем поддержку внешних ключей в SQLite
PRAGMA foreign_keys = ON;

-- 1. Таблица сотрудников (мастеров)
-- Мягкое удаление через поле is_fired сохраняет историю при увольнении
CREATE TABLE IF NOT EXISTS employees (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    specialization TEXT NOT NULL CHECK (specialization IN ('men', 'women', 'universal')),
    salary_percent REAL NOT NULL DEFAULT 30.0 CHECK (salary_percent BETWEEN 0 AND 100),
    hire_date TEXT NOT NULL DEFAULT (DATE('now')),
    is_fired INTEGER NOT NULL DEFAULT 0 CHECK (is_fired IN (0, 1)),
    fire_date TEXT DEFAULT NULL
);

-- 2. Индивидуальный график работы мастера (по дням недели)
CREATE TABLE IF NOT EXISTS schedules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    employee_id INTEGER NOT NULL,
    day_of_week INTEGER NOT NULL CHECK (day_of_week BETWEEN 1 AND 7), -- 1=Пн, 7=Вс
    start_time TEXT NOT NULL CHECK (start_time GLOB '[0-2][0-9]:[0-5][0-9]'),
    end_time TEXT NOT NULL CHECK (end_time GLOB '[0-2][0-9]:[0-5][0-9]'),
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE (employee_id, day_of_week),
    CHECK (start_time < end_time)
);

-- 3. Справочник услуг
CREATE TABLE IF NOT EXISTS services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    duration_min INTEGER NOT NULL CHECK (duration_min > 0),
    price REAL NOT NULL DEFAULT 0.0 CHECK (price >= 0),
    gender_type TEXT NOT NULL DEFAULT 'universal' CHECK (gender_type IN ('men', 'women', 'universal'))
);

-- 4. Клиенты
CREATE TABLE IF NOT EXISTS clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    phone TEXT UNIQUE,
    gender TEXT CHECK (gender IN ('M', 'F')),
    created_at TEXT NOT NULL DEFAULT (DATETIME('now'))
);

-- 5. Записи на услуги (предварительная запись + факт выполнения)
CREATE TABLE IF NOT EXISTS appointments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    employee_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    start_datetime TEXT NOT NULL,
    end_datetime TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'booked' CHECK (status IN ('booked', 'completed', 'cancelled', 'no_show')),
    actual_price REAL DEFAULT NULL CHECK (actual_price >= 0),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    CHECK (end_datetime > start_datetime)
);

-- 6. Фактически выполненные работы (для учета выручки и зарплаты)
CREATE TABLE IF NOT EXISTS completed_works (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    appointment_id INTEGER NOT NULL UNIQUE,
    employee_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    completed_at TEXT NOT NULL DEFAULT (DATETIME('now')),
    amount REAL NOT NULL CHECK (amount >= 0),
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
);

-- ==========================================
-- ТЕСТОВЫЕ ДАННЫЕ
-- ==========================================

-- Сотрудники (1 уволенный для проверки истории)
INSERT INTO employees (full_name, specialization, salary_percent, hire_date, is_fired, fire_date) VALUES
('Иванов Иван', 'men', 40.0, '2023-01-10', 0, NULL),
('Петрова Анна', 'women', 35.0, '2023-05-15', 0, NULL),
('Сидоров Олег', 'universal', 50.0, '2022-11-01', 1, '2024-06-01');

-- График работы
INSERT INTO schedules (employee_id, day_of_week, start_time, end_time) VALUES
(1, 1, '09:00', '18:00'), (1, 3, '09:00', '18:00'), (1, 5, '10:00', '20:00'),
(2, 2, '10:00', '19:00'), (2, 4, '10:00', '19:00'), (2, 6, '11:00', '17:00'),
(3, 1, '09:00', '18:00'), (3, 2, '09:00', '18:00');

-- Услуги
INSERT INTO services (name, duration_min, price, gender_type) VALUES
('Мужская стрижка', 45, 1500.0, 'men'),
('Женская стрижка', 60, 2500.0, 'women'),
('Окрашивание волос', 120, 5000.0, 'women'),
('Борода', 30, 800.0, 'men'),
('Универсальная укладка', 40, 1200.0, 'universal');

-- Клиенты
INSERT INTO clients (full_name, phone, gender) VALUES
('Алексей Смирнов', '+79990001122', 'M'),
('Мария Иванова', '+79990003344', 'F'),
('Дмитрий Кузнецов', '+79990005566', 'M');

-- Записи
INSERT INTO appointments (client_id, employee_id, service_id, start_datetime, end_datetime, status, actual_price) VALUES
(1, 1, 1, '2024-06-10 10:00:00', '2024-06-10 10:45:00', 'completed', 1500.0),
(2, 2, 2, '2024-06-11 11:00:00', '2024-06-11 12:00:00', 'completed', 2500.0),
(3, 1, 4, '2024-06-12 12:00:00', '2024-06-12 12:30:00', 'completed', 800.0),
(2, 2, 3, '2024-06-15 14:00:00', '2024-06-15 16:00:00', 'booked', NULL);

-- Фактически выполненные работы (для completed записей)
INSERT INTO completed_works (appointment_id, employee_id, service_id, completed_at, amount) VALUES
(1, 1, 1, '2024-06-10 10:45:00', 1500.0),
(2, 2, 2, '2024-06-11 12:00:00', 2500.0),
(3, 1, 4, '2024-06-12 12:30:00', 800.0);