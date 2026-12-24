<?php
require 'db.php';
require 'auth.php';

if (isset($_SESSION['user_id'])) {
    header("Location: items.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $parol = trim($_POST['parol'] ?? '');

    if ($login && $parol) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? AND parol = ?");
        $stmt->execute([$login, $parol]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['rol'] = $user['rol'];
            $_SESSION['FIO'] = $user['FIO'];
            header("Location: items.php");
            exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    } else {
        $error = 'Заполните все поля';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <style>
        body { font-family: sans-serif; margin: 50px; display: flex;
            flex-direction: column; justify-content: center; align-items: center;
            text-align: center;}
        form { max-width: 300px; display: flex; flex-direction: column; gap: 10px; }
        input, button { padding: 8px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Вход в систему</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Логин: <input type="text" name="login" required></label>
        <label>Пароль: <input type="password" name="parol" required></label>
        <button type="submit">Войти</button>
    </form>
    <p><a href="register.php">Регистрация</a></p>
</body>
</html>