<?php
// Подключаем Yii, чтобы использовать его компоненты
require_once __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';
$config = require __DIR__ . '/../config/web.php';
(new yii\web\Application($config));

// Подключение к БД (через PDO, как раньше)
$host = 'localhost';
$dbname = 'warehouse_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка БД: " . $e->getMessage());
}

$error = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');

    if (strlen($username) < 3) {
        $error = 'Логин минимум 3 символа';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль минимум 4 символа';
    } elseif (strlen($name) < 2) {
        $error = 'Имя минимум 2 символа';
    } else {
        // Проверка существования
        $stmt = $pdo->prepare("SELECT id FROM user WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Пользователь уже существует';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $authKey = bin2hex(random_bytes(16));
            $role = 'viewer';

            $sql = "INSERT INTO user (username, password_hash, auth_key, role, name) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$username, $hash, $authKey, $role, $name])) {
                // Находим созданного пользователя
                $userModel = \app\models\User::findOne(['username' => $username]);
                if ($userModel) {
                    // Логиним пользователя
                    Yii::$app->user->login($userModel);
                    // Перенаправляем на главную страницу (сайт)
                    header('Location: /site/index');
                    exit;
                } else {
                    $error = 'Пользователь создан, но не найден для входа';
                }
            } else {
                $error = 'Ошибка сохранения';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body {
            font-family: sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 350px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #5a67d8; }
        .error { color: red; text-align: center; }
        .success { color: green; text-align: center; }
        .link { text-align: center; margin-top: 15px; }
        .link a { color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2 style="text-align:center;">📝 Регистрация</h2>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success">✅ Успешно! Перенаправление...</div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Логин" required>
        <input type="text" name="name" placeholder="Имя (как вас зовут)" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <div class="link">
        <a href="/auth/login">Уже есть аккаунт? Войти</a>
    </div>
</div>
</body>
</html>