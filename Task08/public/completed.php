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
    $stmt = $pdo->prepare("DELETE FROM completed_works WHERE id=? AND employee_id=?");
    $stmt->execute([$_GET['delete'], $employeeId]);
    header("Location: completed.php?employee_id=$employeeId");
    exit;
}

// Добавление
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO completed_works (appointment_id, employee_id, service_id, completed_at, amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['appointment_id'],
        $employeeId,
        $_POST['service_id'],
        $_POST['completed_at'],
        $_POST['amount']
    ]);
    header("Location: completed.php?employee_id=$employeeId");
    exit;
}

$stmt = $pdo->prepare("SELECT cw.*, s.name AS service_name FROM completed_works cw LEFT JOIN services s ON cw.service_id = s.id WHERE cw.employee_id=? ORDER BY cw.completed_at DESC");
$stmt->execute([$employeeId]);
$works = $stmt->fetchAll();

$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Выполненные работы</title></head>
<body>
<h1>Выполненные работы: <?= htmlspecialchars($emp['full_name']) ?></h1>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Услуга</th>
        <th>Дата</th>
        <th>Стоимость</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($works as $w): ?>
    <tr>
        <td><?= htmlspecialchars($w['service_name'] ?? '—') ?></td>
        <td><?= htmlspecialchars($w['completed_at']) ?></td>
        <td><?= htmlspecialchars($w['amount']) ?></td>
        <td>
            <a href="completed_edit.php?id=<?= $w['id'] ?>&employee_id=<?= $employeeId ?>">Редактировать</a> |
            <a href="?employee_id=<?= $employeeId ?>&delete=<?= $w['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Добавить выполненную работу</h2>
<form method="post">
    <p>ID записи (appointment_id): <input type="number" name="appointment_id" required></p>
    <p>Услуга:
        <select name="service_id">
            <?php foreach ($services as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Дата: <input type="date" name="completed_at" required></p>
    <p>Стоимость: <input type="number" step="0.01" name="amount" required></p>
    <button type="submit">Добавить</button>
</form>
<p><a href="index.php">Назад к мастерам</a></p>
</body>
</html>
