<?php
require 'db.php';
require 'auth.php';
checkAdmin();

$id = $_GET['id'] ?? '';
$error = '';
$categories = $pdo->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header("Location: items.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_category = $_POST['id_category'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';

    if ($id_category && $name && $price) {
        $stmt = $pdo->prepare("UPDATE items SET id_category = ?, name = ?, description = ?, price = ? WHERE id = ?");
        $stmt->execute([$id_category, $name, $description ?: null, $price, $id]);
        header("Location: items.php");
        exit;
    } else {
        $error = 'Заполните обязательные поля';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Изменить запись</title>
    <style>
        body { font-family: sans-serif; margin: 30px; display: flex;
            flex-direction: column; justify-content: center; align-items: center;
            text-align: center;}
        form { max-width: 350px; display: flex; flex-direction: column; gap: 10px; }
        input, select, button { padding: 8px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Изменение записи</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Категория:
            <select name="id_category" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $item['id_category'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Название: <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required></label>
        <label>Описание: <input type="text" name="description" value="<?= htmlspecialchars($item['description'] ?? '') ?>"></label>
        <label>Цена: <input type="number" step="0.01" name="price" value="<?= $item['price'] ?>" required></label>
        <button type="submit">Сохранить</button>
    </form>
    <p><a href="items.php">Назад к списку</a></p>
</body>
</html>