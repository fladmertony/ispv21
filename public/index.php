<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Окна под ключ — Быстро. Надёжно. Доступно.</title>
  <link rel="stylesheet" href="assets/css/style.css" />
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

<main class="container">
  <section class="section">
    <div class="section-text">
      <h2>О нас</h2>
      <p>
        Мы — команда профессионалов с 10-летним опытом установки и замены оконных конструкций. 
        Работаем с пластиковыми, деревянными и алюминиевыми окнами. 
        Наш приоритет — качество, честные цены и соблюдение сроков.
      </p>
      <p>
        Более 1500 довольных клиентов по всему региону. Мы не просто ставим окна — 
        мы создаём уют и тишину в вашем доме.
      </p>
    </div>
    <div class="section-image">
      <img src="assets/src/windower.png" alt="Наши мастера на объекте">
    </div>
  </section>

  <section class="section alt">
    <div class="section-text">
      <h2>Оставьте заявку уже сегодня!</h2>
      <p>
        Рассчитайте стоимость установки окон онлайн. Выберите тип работ: 
        демонтаж, монтаж или полный комплект — и получите точную цену сразу.
      </p>
      <p>
        Наши специалисты свяжутся с вами в течение часа, чтобы согласовать дату выезда.
      </p>
      <a href="new_request.php" class="btn">Подать заявку</a>
    </div>
    <div class="section-image">
      <img src="assets/src/windower2.jpeg" alt="Процесс расчёта стоимости">
    </div>
  </section>
</main>

<footer>
  <div class="footer-content">
    <div class="footer-logo">ОкнаПро</div>
    <nav class="footer-nav">
      <a href="index.php">Главная</a>
      <a href="new_request.php">Подать заявку</a>
      <?php if ($isLoggedIn): ?>
        <a href="dashboard.php">Мои заявки</a>
        <a href="logout.php">Выйти</a>
      <?php else: ?>
        <a href="login.php">Войти</a>
        <a href="registration.php">Регистрация</a>
        
      <?php endif; ?>
    </nav>
  </div>
  <div class="footer-bottom">
    &copy; 2025 ОкнаПро. Все права защищены.
  </div>
</footer>

</body>
</html>