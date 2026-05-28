<?php
session_start();

// Если пользователь уже авторизован, перенаправляем
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['admin']) && $_SESSION['admin']) {
        header('Location: admin.php');
    } else {
        header('Location: create.php');
    }
    exit;
}

$error = false;
$error_message = '';
$success = false;
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    
    $form_data = compact('login', 'fullname', 'phone', 'email');
    
    // Валидация данных
    $errors = [];
    
    if (empty($login)) {
        $errors[] = 'Логин обязателен для заполнения';
    } elseif (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $errors[] = 'Логин должен содержать только латиницу и цифры, минимум 6 символов';
    }
    
    if (empty($password)) {
        $errors[] = 'Пароль обязателен для заполнения';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать минимум 8 символов';
    }
    
    if (empty($fullname)) {
        $errors[] = 'ФИО обязательно для заполнения';
    } elseif (strlen($fullname) < 5) {
        $errors[] = 'Введите полное ФИО';
    }
    
    if (empty($phone)) {
        $errors[] = 'Телефон обязателен для заполнения';
    } elseif (!preg_match('/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors[] = 'Телефон должен быть в формате +7(XXX)XXX-XX-XX';
    }
    
    if (empty($email)) {
        $errors[] = 'Email обязателен для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }
    
    if (empty($errors)) {
        include('bd.php');
        
        // Проверка на существование логина
        $stmt = $con->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = true;
            $error_message = 'Пользователь с таким логином уже существует';
        } else {
            // Проверка на существование email
            $stmt = $con->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = true;
                $error_message = 'Пользователь с таким email уже существует';
            } else {
                // ТОЛЬКО ХЕШИРОВАНИЕ ПАРОЛЯ (добавлена эта строка)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $con->prepare("INSERT INTO users (login, password, fullname, phone, email, is_admin) VALUES (?, ?, ?, ?, ?, 0)");
                $stmt->bind_param("sssss", $login, $hashed_password, $fullname, $phone, $email);
                
                if ($stmt->execute()) {
                    $success = true;
                    // Перенаправление через 2 секунды
                    header('refresh:2;url=login.php');
                } else {
                    $error = true;
                    $error_message = 'Ошибка при регистрации: ' . $con->error;
                }
                $stmt->close();
            }
        }
        $stmt->close();
    } else {
        $error = true;
        $error_message = implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

<div class="form-container">

    <div class="form-icon">📝</div>
    <h1>Создание аккаунта</h1>
    <p class="form-subtitle">Заполните форму для регистрации</p>

    <?php if($success): ?>
        <div class="success">
            <span class="success-icon"></span>
            Регистрация успешна! Перенаправление на страницу входа...
        </div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="error">
            <span class="error-icon"></span>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label for="fullname">
                <span class="label-icon"></span>
                ФИО
            </label>
            <input 
                type="text" 
                id="fullname"
                name="fullname" 
                placeholder="Иванов Иван Иванович"
                value="<?php echo htmlspecialchars($form_data['fullname'] ?? ''); ?>"
                required
            >
            <small class="input-hint">Введите полное имя и фамилию</small>
        </div>

        <div class="input-group">
            <label for="phone">
                <span class="label-icon"></span>
                Телефон
            </label>
            <input 
                type="tel" 
                id="phone"
                name="phone" 
                placeholder="+7(999)123-45-67"
                value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>"
                required
            >
            <small class="input-hint">Формат: +7(XXX)XXX-XX-XX</small>
        </div>

        <div class="input-group">
            <label for="email">
                <span class="label-icon"></span>
                E-mail
            </label>
            <input 
                type="email" 
                id="email"
                name="email" 
                placeholder="ivan@example.com"
                value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                required
            >
            <small class="input-hint">На этот адрес будут приходить уведомления</small>
        </div>

        <div class="input-group">
            <label for="login">
                <span class="label-icon"></span>
                Логин
            </label>
            <input 
                type="text" 
                id="login"
                name="login" 
                placeholder="ivan123"
                value="<?php echo htmlspecialchars($form_data['login'] ?? ''); ?>"
                required
            >
            <small class="input-hint">Минимум 6 символов, только латиница и цифры</small>
        </div>

        <div class="input-group">
            <label for="password">
                <span class="label-icon"></span>
                Пароль
            </label>
            <input 
                type="password" 
                id="password"
                name="password" 
                placeholder="Минимум 8 символов"
                required
            >
            <small class="input-hint">Минимум 8 символов</small>
        </div>

        <button type="submit" name="register" class="submit-btn">
            <span class="btn-icon"></span>
            Зарегистрироваться
        </button>

        <div class="form-footer">
            <p>
                Уже зарегистрированы?
                <a href="login.php">Войти в аккаунт</a>
            </p>
        </div>
    </form>
</div>

</body>
</html>