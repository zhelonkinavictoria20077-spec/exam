<?php
session_start();
if (!isset($_SESSION['user_id'])) die('Чтобы оставить заявку, надо войти в аккаунт.');

$success = false;
$error = false;
$error_msg = '';

// Обработка выхода
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review = $_POST['review'];
    $date = $_POST['date'];
    $venue = $_POST['venue'];
    $payment = $_POST['payment'];
    $status = 'Новая';
    
    include('bd.php');
    
    $user_id = (int)$_SESSION['user_id'];
    $review = $con->real_escape_string($review);
    $venue = $con->real_escape_string($venue);
    $payment = $con->real_escape_string($payment);
    
    $query = $con->query("INSERT INTO request (review, date, curses, payment, user_id, status) 
                          VALUES ('$review', '$date', '$venue', '$payment', '$user_id', '$status')");
    
    if (!$query) {
        $error = true;
        $error_msg = 'Ошибка: ' . $con->error;
    } else {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заявки</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header>
      <div class="logo">
        <img src="img/logo.png" alt="Банкетам.Нет">
        Банкетам.Нет
    </div>
    <nav>
        <a href="index.php">Главная</a>
        <a href="history.php">Мои заявки</a>
        <a href="create.php">Новая заявка</a>
        <a href="?logout=1">Выход</a>
    </nav>
</header>

<div class="form-container">

    <h1>Оформление заявки</h1>
    <p class="form-subtitle">Заполните форму для бронирования</p>

    <?php if($success): ?>
        <div class="success">
            <span class="success-icon">✅</span>
            Заявка успешно отправлена!
        </div>
    <?php endif; ?>

    <?php if($error && isset($error_msg)): ?>
        <div class="error">
            <span class="error-icon">⚠️</span>
            <?php echo htmlspecialchars($error_msg); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label for="review">
                <span class="label-icon">📝</span>
                Описание мероприятия / пожелания
            </label>
            <textarea 
                id="review" 
                name="review" 
                placeholder="Расскажите о вашем мероприятии, количестве гостей, особых пожеланиях..."
                rows="4" 
                required
            ></textarea>
        </div>

        <div class="input-group">
            <label for="venue">
                <span class="label-icon">🏢</span>
                Выберите помещение
            </label>
            <select id="venue" name="venue" required>
                <option value="">Выберите помещение</option>
                <option value="Банкетный зал">Банкетный зал</option>
                <option value="Ресторан">Ресторан</option>
                <option value="Летняя веранда">Летняя веранда</option>
                <option value="Закрытая веранда">Закрытая веранда</option>
            </select>
        </div>

        <div class="input-group">
            <label for="date">
                <span class="label-icon">📅</span>
                Дата и время банкета
            </label>
            <input 
                type="datetime-local" 
                id="date" 
                name="date" 
                required
            >
            <small class="input-hint">Выберите удобную дату и время проведения мероприятия</small>
        </div>

        <div class="input-group">
            <label for="payment">
                <span class="label-icon">💰</span>
                Способ оплаты
            </label>
            <select id="payment" name="payment" required>
                <option value="">Выберите способ оплаты</option>
                <option value="Наличными">Наличными</option>
                <option value="Банковская карта">Банковская карта</option>
                <option value="Онлайн-оплата">Онлайн-оплата</option>
            </select>
            <small class="input-hint">Выберите удобный способ оплаты</small>
        </div>

        <button type="submit" name="create_booking" class="submit-btn">
            <span class="btn-icon">📨</span>
            Отправить заявку
        </button>
    </form>
</div>

</body>
</html>