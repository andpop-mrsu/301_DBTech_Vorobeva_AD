<?php
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE employees SET full_name=?, specialization=?, salary_percent=?, hire_date=?, is_fired=? WHERE id=?");
    $stmt->execute([
        $_POST['full_name'],
        $_POST['specialization'],
        $_POST['salary_percent'] ?: null,
        $_POST['hire_date'] ?: null,
        isset($_POST['is_fired']) ? 1 : 0,
        $id
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?");
$stmt->execute([$id]);
$emp = $stmt->fetch();
if (!$emp) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Редактировать мастера</title></head>
<body>
<h1>Редактировать мастера</h1>
<form method="post">
    <p>ФИО: <input type="text" name="full_name" value="<?= htmlspecialchars($emp['full_name']) ?>" required></p>
    <p>Специализация:
        <select name="specialization">
            <?php foreach (['men','women','universal'] as $spec): ?>
                <option value="<?= $spec ?>" <?= $emp['specialization'] === $spec ? 'selected' : '' ?>><?= $spec ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Процент зарплаты: <input type="number" step="0.01" name="salary_percent" value="<?= htmlspecialchars($emp['salary_percent'] ?? '') ?>"></p>
    <p>Дата найма: <input type="date" name="hire_date" value="<?= htmlspecialchars($emp['hire_date'] ?? '') ?>"></p>
    <p>Уволен: <input type="checkbox" name="is_fired" value="1" <?= $emp['is_fired'] ? 'checked' : '' ?>></p>
    <button type="submit">Сохранить</button>
</form>
<p><a href="index.php">Назад</a></p>
</body>
</html>
