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

    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $userRole = $stmt->fetchColumn();

    if ($userRole !== '1') {
        die('Доступ запрещён. Требуются права администратора.');
    }

    if ($_POST && isset($_POST['update_date']) && isset($_POST['request_id'])) {
        $request_id = (int)$_POST['request_id'];
        $new_date = $_POST['new_date'];

        if ($new_date && $request_id) {
            $stmt = $conn->prepare("UPDATE requests SET work_date = ? WHERE id = ?");
            $stmt->execute([$new_date, $request_id]);
            $page = $_GET['page'] ?? 1;
            header("Location: admin.php?page=" . $page);
            exit();
        }
    }
    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalStmt = $conn->query("SELECT COUNT(*) FROM requests");
    $totalRequests = (int)$totalStmt->fetchColumn();

    $stmt = $conn->prepare("
        SELECT 
            r.id,
            r.work_date,
            r.total_price,
            r.include_dismantling,
            r.include_installation,
            u.name AS user_name,
            wt.name AS window_type
        FROM requests r
        JOIN users u ON r.user_id = u.id
        JOIN window_types wt ON r.window_type_id = wt.id
        ORDER BY r.created_at DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $requests = $stmt->fetchAll();

    $totalValidStmt = $conn->query("
        SELECT COUNT(*) 
        FROM requests r
        JOIN users u ON r.user_id = u.id
        JOIN window_types wt ON r.window_type_id = wt.id
    ");
    $totalValidRequests = (int)$totalValidStmt->fetchColumn();
    $totalPages = max(1, ceil($totalValidRequests / $limit));

} catch (PDOException $e) {
    die('Ошибка при загрузке заявок.');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Панель администратора — ОкнаПро</title>
  <link rel="stylesheet" href="assets/css/admin.css">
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

<div class="wrapper">
  <main class="admin-container">
    <div class="admin-card">
      <h2>Панель администратора</h2>
      <p class="subtitle">Всего валидных заявок: <?= $totalValidRequests ?></p>
      <?php if ($totalRequests > $totalValidRequests): ?>
        <p class="note">Есть <?= $totalRequests - $totalValidRequests ?> заявок с некорректными данными (битые связи).</p>
      <?php endif; ?>

      <?php if (empty($requests)): ?>
        <p class="no-requests">Заявок пока нет.</p>
      <?php else: ?>
        <div class="requests-list">
          <?php foreach ($requests as $req): ?>
            <div class="request-item">
              <div class="request-header">
                <span class="id">Заявка №<?= $req['id'] ?></span>
                <span class="price"><?= number_format($req['total_price'], 2, ',', ' ') ?> ₽</span>
              </div>
              <div class="request-details">
                <p><strong>Пользователь:</strong> <?= htmlspecialchars($req['user_name']) ?></p>
                <p><strong>Тип окна:</strong> <?= htmlspecialchars($req['window_type']) ?></p>
                <p><strong>Дата работ:</strong> 
                  <span class="work-date"><?= date('d.m.Y', strtotime($req['work_date'])) ?></span>
                  <button type="button" class="btn-edit-date" onclick="showForm(<?= $req['id'] ?>)">Изменить</button>
                </p>
                <form method="POST" class="date-form" id="form-<?= $req['id'] ?>" style="display:none;">
                  <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                  <input type="hidden" name="update_date" value="1">
                  <input type="date" name="new_date" value="<?= $req['work_date'] ?>" required>
                  <button type="submit" class="btn-small">Сохранить</button>
                  <button type="button" class="btn-cancel" onclick="hideForm(<?= $req['id'] ?>)">Отмена</button>
                </form>
                <p><strong>Доп. работы:</strong> 
                  <?= ($req['include_dismantling'] ? 'Демонтаж, ' : '') ?>
                  <?= ($req['include_installation'] ? 'Монтаж' : '') ?>
                  <?= (!$req['include_dismantling'] && !$req['include_installation']) ? '—' : '' ?>
                </p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <div class="pagination">
            <?php if ($page > 1): ?>
              <a href="?page=<?= $page - 1 ?>" class="pagination-btn">&laquo; Назад</a>
            <?php endif; ?>

            <span class="page-info">Страница <?= $page ?> из <?= $totalPages ?></span>

            <?php if ($page < $totalPages): ?>
              <a href="?page=<?= $page + 1 ?>" class="pagination-btn">Вперёд &raquo;</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </main>
</div>

<footer>
  <div class="footer-content">
    <div class="footer-logo">ОкнаПро</div>
    <nav class="footer-nav">
      <a href="index.php">Главная</a>
      <a href="new_request.php">Подать заявку</a>
      <a href="dashboard.php">Мои заявки</a>
      <a href="admin.php">Админка</a>
      <a href="logout.php">Выйти</a>
    </nav>
  </div>
  <div class="footer-bottom">
    &copy; 2025 ОкнаПро. Все права защищены.
  </div>
</footer>

<script>
function showForm(id) {
    document.getElementById('form-' + id).style.display = 'block';
    document.querySelector(`[onclick="showForm(${id})"]`).style.display = 'none';
}

function hideForm(id) {
    document.getElementById('form-' + id).style.display = 'none';
    document.querySelector(`[onclick="showForm(${id})"]`).style.display = 'inline-block';
}
</script>

</body>
</html>