<?php
require 'db.php';
require 'auth.php';
checkAuth();

$stmt = $pdo->query("SELECT i.*, c.name AS category_name FROM items i JOIN categories c ON i.id_category = c.id");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список записей</title>
    <style>
        body { font-family: sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 6px 12px; text-decoration: none; background: #007bff; color: white; border-radius: 3px; }
        .btn-logout { background: #dc3545; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-del { background: #dc3545; }
    </style>
</head>
<body>
    <div class="top-bar">
        <div>
            Вы вошли как: <strong><?= htmlspecialchars($_SESSION['FIO']) ?></strong> (<?= htmlspecialchars($_SESSION['rol']) ?>)
        </div>
        <div>
            <?php if ($_SESSION['rol'] === 'администратор'): ?>
                <a href="add_item.php" class="btn">Добавить запись</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-logout">Выйти</a>
        </div>
    </div>

    <h2>Список записей</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Категория</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Цена</th>
                <?php if ($_SESSION['rol'] === 'администратор'): ?>
                    <th>Действия</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['category_name']) ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['description'] ?? '') ?></td>
                    <td><?= $u['price'] ?></td>
                    <?php if ($_SESSION['rol'] === 'администратор'): ?>
                        <td>
                            <a href="edit_item.php?id=<?= $u['id'] ?>" class="btn btn-edit">Изменить</a>
                            <a href="delete_item.php?id=<?= $u['id'] ?>" class="btn btn-del" onclick="return confirm('Удалить запись?')">Удалить</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>