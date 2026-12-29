<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO employees (full_name, specialization, salary_percent, hire_date, is_fired) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['full_name'],
        $_POST['specialization'],
        $_POST['salary_percent'] ?: null,
        $_POST['hire_date'] ?: null,
        isset($_POST['is_fired']) ? 1 : 0
    ]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Добавить мастера</title></head>
<body>
<h1>Добавить мастера</h1>
<form method="post">
    <p>ФИО: <input type="text" name="full_name" required></p>
    <p>Специализация:
        <select name="specialization">
            <option value="men">men</option>
            <option value="women">women</option>
            <option value="universal">universal</option>
        </select>
    </p>
    <p>Процент зарплаты: <input type="number" step="0.01" name="salary_percent"></p>
    <p>Дата найма: <input type="date" name="hire_date"></p>
    <p>Уволен: <input type="checkbox" name="is_fired" value="1"></p>
    <button type="submit">Сохранить</button>
</form>
<p><a href="index.php">Назад</a></p>
</body>



