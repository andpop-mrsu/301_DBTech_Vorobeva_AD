<?php
require_once __DIR__ . '/../config.php';

$employeeId = $_GET['employee_id'] ?? null;
if (!$employeeId) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?");
$stmt->execute([$employeeId]);
$emp = $stmt->fetch();
if (!$emp) { header('Location: index.php'); exit; }

// Удаление
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id=? AND employee_id=?");
    $stmt->execute([$_GET['delete'], $employeeId]);
    header("Location: schedules.php?employee_id=$employeeId");
    exit;
}

// Добавление
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO schedules (employee_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$employeeId, $_POST['day_of_week'], $_POST['start_time'], $_POST['end_time']]);
    header("Location: schedules.php?employee_id=$employeeId");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM schedules WHERE employee_id=? ORDER BY day_of_week, start_time");
$stmt->execute([$employeeId]);
$schedules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>График мастера</title></head>
<body>
<h1>График: <?= htmlspecialchars($emp['full_name']) ?></h1>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>День недели</th>
        <th>Начало</th>
        <th>Конец</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($schedules as $s): ?>
    <tr>
        <td><?= $s['day_of_week'] ?></td>
        <td><?= $s['start_time'] ?></td>
        <td><?= $s['end_time'] ?></td>
        <td>
            <a href="schedule_edit.php?id=<?= $s['id'] ?>&employee_id=<?= $employeeId ?>">Редактировать</a> |
            <a href="?employee_id=<?= $employeeId ?>&delete=<?= $s['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Добавить запись</h2>
<form method="post">
    <p>День недели: <input type="number" name="day_of_week" min="1" max="7" required></p>
    <p>Начало: <input type="time" name="start_time" required></p>
    <p>Конец: <input type="time" name="end_time" required></p>
    <button type="submit">Добавить</button>
</form>
<p><a href="index.php">Назад к мастерам</a></p>
</body>
</html>
