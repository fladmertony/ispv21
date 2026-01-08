<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

$host = 'MySQL-8.0';
$dbname = 'okna';
$username = 'root';
$password_db = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password_db);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->query("SELECT id, name, base_price FROM window_types");
    $windowTypes = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Ошибка загрузки типов окон.');
}

if ($_POST) {
    $window_type_id = $_POST['window_type'] ?? 0;
    $work_date = $_POST['work_date'] ?? '';
    $dismantling = isset($_POST['dismantling']);
    $installation = isset($_POST['installation']);

    if (!$window_type_id || !$work_date) {
        $error = 'Выберите тип окна и дату работ.';
    } else {
        $type = null;
        foreach ($windowTypes as $t) {
            if ($t['id'] == $window_type_id) {
                $type = $t;
                break;
            }
        }

        if (!$type) {
            $error = 'Некорректный тип окна.';
        } else {
            $x = $type['base_price'];
            $total = $x; 

            if ($dismantling) $total += $x / 2;
            if ($installation) $total += $x * 2;

            try {
                $stmt = $conn->prepare("
                    INSERT INTO requests (
                        user_id, window_type_id, include_dismantling,
                        include_installation, total_price, work_date
                    ) VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $_SESSION['user_id'],
                    $window_type_id,
                    (int)$dismantling,
                    (int)$installation,
                    $total,
                    $work_date
                ]);

                $success = 'Заявка успешно создана!';
            } catch (PDOException $e) {
                $error = 'Не удалось сохранить заявку. Попробуйте позже.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Подать заявку — ОкнаПро</title>
  <link rel="stylesheet" href="assets/css/new_request.css" />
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

<main class="form-container">
  <div class="form-card">
    <h2>Новая заявка на остекление</h2>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" id="requestForm">
      <div class="form-group">
        <label for="window_type">Тип окна</label>
        <select name="window_type" id="window_type" required>
          <option value="">— Выберите —</option>
          <?php foreach ($windowTypes as $type): ?>
            <option value="<?= $type['id'] ?>" 
              <?= (($_POST['window_type'] ?? '') == $type['id']) ? 'selected' : '' ?>
              data-price="<?= $type['base_price'] ?>">
              <?= htmlspecialchars($type['name']) ?> (от <?= $type['base_price'] ?> ₽)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Дополнительные работы</label>
        <div class="checkbox-group">
          <label>
            <input type="checkbox" name="dismantling" id="dismantling"
              <?= isset($_POST['dismantling']) ? 'checked' : '' ?>>
            Демонтаж старых окон (+50% от базовой стоимости)
          </label>
          <label>
            <input type="checkbox" name="installation" id="installation"
              <?= isset($_POST['installation']) ? 'checked' : '' ?>>
            Установка новых окон (+200% от базовой стоимости)
          </label>
        </div>
      </div>

      <div class="form-group">
        <label for="work_date">Дата выполнения работ</label>
        <input type="date" id="work_date" name="work_date" 
          value="<?= htmlspecialchars($_POST['work_date'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <p class="total-display">
          Итоговая стоимость: <span id="totalPrice">—</span> ₽
        </p>
      </div>

      <button type="submit" class="btn">Отправить заявку</button>
    </form>
  </div>
</main>

<footer>
  <div class="footer-content">
    <div class="footer-logo">ОкнаПро</div>
    <nav class="footer-nav">
      <a href="index.php">Главная</a>
      <a href="new_request.php">Подать заявку</a>
      <?php if (isset($_SESSION['user_id'])): ?>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const windowType = document.getElementById('window_type');
    const dismantling = document.getElementById('dismantling');
    const installation = document.getElementById('installation');
    const totalPriceEl = document.getElementById('totalPrice');

    function calculateTotal() {
        const selectedOption = windowType.options[windowType.selectedIndex];
        if (!selectedOption.value) {
            totalPriceEl.textContent = '—';
            return;
        }

        const basePrice = parseFloat(selectedOption.getAttribute('data-price'));
        let total = basePrice; // окно всегда входит

        if (dismantling.checked) total += basePrice / 2;
        if (installation.checked) total += basePrice * 2;

        totalPriceEl.textContent = total.toFixed(2);
    }

    windowType.addEventListener('change', calculateTotal);
    dismantling.addEventListener('change', calculateTotal);
    installation.addEventListener('change', calculateTotal);

    calculateTotal();
});
</script>

</body>
</html>