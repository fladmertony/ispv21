<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Все поля обязательны.';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть минимум 6 символов.';
    } else {
        $host = 'MySQL-8.0';
        $dbname = 'okna'; 
        $username = 'root';
        $password_db = '';

        try {
            $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password_db);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email уже зарегистрирован.';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashed]);

                $success = 'Регистрация успешна! Теперь вы можете войти.';
            }

            $conn = null; 
        } catch (PDOException $e) {
            $error = 'Ошибка базы данных. Попробуйте позже.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Регистрация — ОкнаПро</title>
  <link rel="stylesheet" href="assets/css/registration.css" />
</head>
<body>

<header>
  <a href="index.php" class="logo">ОкнаПро</a>
  <nav>
    <a href="index.php">Главная</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="dashboard.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a>
      <a href="new_request.php">Подать заявку</a>
      <a href="logout.php">Выйти</a>
    <?php else: ?>
      <a href="login.php">Войти</a>
      <a href="registration.php">Регистрация</a>
    <?php endif; ?>
  </nav>
</header>

<main class="auth-container">
  <div class="auth-card">
    <h2>Создать аккаунт</h2>
      
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="name">Имя</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" minlength="6" required>
      </div>
      <div class="form-group">
        <label for="password_confirm">Подтвердите пароль</label>
        <input type="password" id="password_confirm" name="password_confirm" minlength="6" required>
      </div>
      <button type="submit" class="btn">Зарегистрироваться</button>
    </form>
    <p class="auth-link">
      Уже есть аккаунт? <a href="login.php">Войти</a>
    </p>
  </div>
</main>

<footer>
  <div class="footer-content">
    <div class="footer-logo">ОкнаПро</div>
    <nav class="footer-nav">
      <a href="index.php">Главная</a>
      <a href="new_request.php">Подать заявку</a>
      <a href="login.php">Войти</a>
    </nav>
  </div>
  <div class="footer-bottom">
    &copy; 2025 ОкнаПро. Все права защищены.
  </div>
</footer>

</body>
</html>