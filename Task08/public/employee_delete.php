<?php
require_once __DIR__ . '/../config.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id=?");
    $stmt->execute([$id]);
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
<head><meta charset="UTF-8"><title>Удалить мастера</title></head>
<body>
<h1>Удалить мастера</h1>
<p>Вы уверены, что хотите удалить мастера <strong><?= htmlspecialchars($emp['full_name']) ?></strong>?</p>
<form method="post">
    <button type="submit">Да, удалить</button>
    <a href="index.php">Отмена</a>
</form>
</body>
</html>
