<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$host = 'MySQL-8.0';
$dbname = 'okna';
$username = 'root';
$password_db = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password_db);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("
        SELECT 
            r.id,
            r.work_date,
            r.total_price,
            r.include_dismantling,
            r.include_installation,
            wt.name AS window_type
        FROM requests r
        JOIN window_types wt ON r.window_type_id = wt.id
        WHERE r.user_id = ?
        ORDER BY r.id DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Ошибка загрузки заявок.');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Мои заявки — ОкнаПро</title>
  <link rel="stylesheet" href="assets/css/dashboard.css" />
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
      <a href="register.php">Регистрация</a>
    <?php endif; ?>
  </nav>
</header>

<main class="dashboard-container">
  <div class="dashboard-card">
    <h2>Привет, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
    <p class="dashboard-subtitle">Ваши заявки на оконные работы</p>

    <?php if (empty($requests)): ?>
      <p class="no-requests">У вас пока нет заявок.</p>
      <a href="new_request.php" class="btn">Подать первую заявку</a>
    <?php else: ?>
      <div class="requests-list">
        <?php foreach ($requests as $req): ?>
          <div class="request-item">
            <div class="request-header">
              <h3><?= htmlspecialchars($req['window_type']) ?></h3>
              <span class="price"><?= number_format($req['total_price'], 2, ',', ' ') ?> ₽</span>
            </div>
            <div class="request-details">
              <p><strong>Дата работ:</strong> <?= date('d.m.Y', strtotime($req['work_date'])) ?></p>
              <p><strong>Виды работ:</strong> 
                <?= ($req['include_dismantling'] ? 'Демонтаж, ' : '') ?>
                <?= ($req['include_installation'] ? 'Монтаж' : '') ?>
                <?= (!$req['include_dismantling'] && !$req['include_installation']) ? 'Без доп. работ' : '' ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<footer>
  <div class="footer-content">
    <div class="footer-logo">ОкнаПро</div>
    <nav class="footer-nav">
      <a href="index.php">Главная</a>
      <a href="new_request.php">Подать заявку</a>
      <a href="dashboard.php">Мои заявки</a>
      <a href="logout.php">Выйти</a>
    </nav>
  </div>
  <div class="footer-bottom">
    &copy; 2025 ОкнаПро. Все права защищены.
  </div>
</footer>

</body>
</html>