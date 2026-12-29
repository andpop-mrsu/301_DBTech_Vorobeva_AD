<?php
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;
$employeeId = $_GET['employee_id'] ?? null;
if (!$id || !$employeeId) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE schedules SET day_of_week=?, start_time=?, end_time=? WHERE id=? AND employee_id=?");
    $stmt->execute([$_POST['day_of_week'], $_POST['start_time'], $_POST['end_time'], $id, $employeeId]);
    header("Location: schedules.php?employee_id=$employeeId");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM schedules WHERE id=? AND employee_id=?");
$stmt->execute([$id, $employeeId]);
$s = $stmt->fetch();
if (!$s) { header("Location: schedules.php?employee_id=$employeeId"); exit; }
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Редактировать график</title></head>
<body>
<h1>Редактировать запись графика</h1>
<form method="post">
    <p>День недели: <input type="number" name="day_of_week" min="1" max="7" value="<?= $s['day_of_week'] ?>" required></p>
    <p>Начало: <input type="time" name="start_time" value="<?= $s['start_time'] ?>" required></p>
    <p>Конец: <input type="time" name="end_time" value="<?= $s['end_time'] ?>" required></p>
    <button type="submit">Сохранить</button>
</form>
<p><a href="schedules.php?employee_id=<?= $employeeId ?>">Назад</a></p>
</body>
</html>
