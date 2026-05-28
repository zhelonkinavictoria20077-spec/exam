<?php
session_start();

// ЕСЛИ ПОЛЬЗОВАТЕЛЬ УЖЕ АВТОРИЗОВАН
if(isset($_SESSION['user_id'])){

    if(
        isset($_SESSION['is_admin']) &&
        $_SESSION['is_admin'] == 1
    ){
        header("Location: admin.php");
    }
    else{
        header("Location: create.php");
    }

    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    // ПРОВЕРКА ПУСТЫХ ПОЛЕЙ
    if(empty($login) || empty($password)){

        $error = "Пожалуйста, заполните все поля";

    } else {

        include('bd.php');

        // ПОДГОТОВЛЕННЫЙ ЗАПРОС
        $stmt = $con->prepare("
            SELECT * FROM users
            WHERE login = ?
        ");

        $stmt->bind_param("s", $login);

        $stmt->execute();

        $result = $stmt->get_result();

        // ЕСЛИ ПОЛЬЗОВАТЕЛЬ НЕ НАЙДЕН
        if($result->num_rows == 0){

            $error = "Неверный логин или пароль";

        } else {

            $user = $result->fetch_assoc();

            // ПРОВЕРКА ПАРОЛЯ
            if(password_verify($password, $user['password'])){

                $error = "Неверный логин или пароль";

            } else {

                // СОЗДАНИЕ СЕССИИ
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['user_fullname'] = $user['fullname'];
                $_SESSION['is_admin'] = $user['is_admin'];

                // ЕСЛИ АДМИН
                if($user['is_admin'] == 1){

                    header("Location: admin.php");

                } else {

                    header("Location: create.php");

                }
                exit();
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="form-container">

    <div class="form-icon">🔐</div>
    <h1>Добро пожаловать!</h1>
    <p class="form-subtitle">Войдите в свой аккаунт</p>

    <?php if($error != ""): ?>
        <div class="error">
            <span class="error-icon">⚠️</span>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label for="login">
                <span class="label-icon"></span>
                Логин
            </label>
            <input
                type="text"
                id="login"
                name="login"
                placeholder="Введите ваш логин"
                required
            >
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
                placeholder="Введите пароль"
                required
            >
        </div>

        <button type="submit" name="login_btn" class="submit-btn">
            <span class="btn-icon"></span>
            Войти
        </button>

        <div class="form-footer">
            <p>
                Еще не зарегистрированы?
                <a href="register.php">Создать аккаунт</a>
            </p>
        </div>
    </form>
</div>

</body>
</html>