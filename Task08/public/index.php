<?php
require_once __DIR__ . '/../config.php';

$stmt = $pdo->query("SELECT * FROM employees ORDER BY full_name ASC");
$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Парикмахерская — мастера</title>
</head>
<body>
    <h1>Мастера</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ФИО</th>
            <th>Специализация</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?= htmlspecialchars($emp['full_name']) ?></td>
            <td><?= htmlspecialchars($emp['specialization']) ?></td>
            <td>
                <a href="employee_edit.php?id=<?= $emp['id'] ?>">Редактировать</a> |
                <a href="employee_delete.php?id=<?= $emp['id'] ?>">Удалить</a> |
                <a href="schedules.php?employee_id=<?= $emp['id'] ?>">График</a> |
                <a href="completed.php?employee_id=<?= $emp['id'] ?>">Выполненные работы</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="employee_add.php">Добавить мастера</a>
</body>
</html>
