<?php
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;
$employeeId = $_GET['employee_id'] ?? null;
if (!$id || !$employeeId) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE completed_works SET appointment_id=?, service_id=?, completed_at=?, amount=? WHERE id=? AND employee_id=?");
    $stmt->execute([
        $_POST['appointment_id'],
        $_POST['service_id'],
        $_POST['completed_at'],
        $_POST['amount'],
        $id,
        $employeeId
    ]);
    header("Location: completed.php?employee_id=$employeeId");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM completed_works WHERE id=? AND employee_id=?");
$stmt->execute([$id, $employeeId]);
$w = $stmt->fetch();
if (!$w) { header("Location: completed.php?employee_id=$employeeId"); exit; }

$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Редактировать выполненную работу</title></head>
<body>
<h1>Редактировать выполненную работу</h1>
<form method="post">
    <p>ID записи (appointment_id): <input type="number" name="appointment_id" value="<?= $w['appointment_id'] ?>" required></p>
    <p>Услуга:
        <select name="service_id">
            <?php foreach ($services as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $w['service_id'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Дата: <input type="date" name="completed_at" value="<?= $w['completed_at'] ?>" required></p>
    <p>Стоимость: <input type="number" step="0.01" name="amount" value="<?= $w['amount'] ?>" required></p>
    <button type="submit">Сохранить</button>
</form>
<p><a href="completed.php?employee_id=<?= $employeeId ?>">Назад</a></p>
</body>
</html>
