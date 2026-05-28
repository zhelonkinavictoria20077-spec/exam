<?php 
session_start(); 

// Обработка выхода
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Проверка, является ли пользователь администратором
$is_admin = false;
if (isset($_SESSION['user_login']) && $_SESSION['user_login'] === 'Admin26') {
    $is_admin = true;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Банкетам.Нет - Организация банкетов</title>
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
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($is_admin): ?>
                <a href="admin.php">Панель администратора</a>
            <?php else: ?>
                <a href="history.php">Мои заявки</a>
                <a href="create.php">Оформить заявку</a>
            <?php endif; ?>
            <a href="?logout=1">Выход</a>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <div class="slider">
        <button class="prev">❮</button>
        <div class="slides">
            <img src="img/1.jpg" class="slide active">
            <img src="img/2.jpg" class="slide">
            <img src="img/3.jpg" class="slide">
            <img src="img/4.jpg" class="slide">
        </div>
        <button class="next">❯</button>
    </div>
    <div class="hero-content">
        <h1>Организация банкетов быстро и удобно</h1>
        <p>Выбирайте ресторан, зал или веранду для проведения мероприятий.</p>
        <?php if(isset($_SESSION['user_id']) && !$is_admin): ?>
            <a href="create.php" class="btn">Забронировать помещение</a>
        <?php elseif(!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="btn">Забронировать помещение</a>
        <?php endif; ?>
    </div>
</section>

<!-- СЕКЦИЯ О НАС -->
<section class="about-section">
    <div class="about-header">
        <h3>Почему выбирают нас</h3>
        <h2>О компании</h2>
        <p>Мы делаем праздники незабываемыми с 2015 года</p>
    </div>
</section>

<!-- ДВА БЛОКА РЯДОМ -->
<section class="advantages-row">
    <div class="advantage-card advantage-card-1">
        <div class="advantage-card-overlay"></div>
        <div class="advantage-card-content">
            <div class="advantage-card-icon"></div>
            <h3>Лучшие залы и рестораны</h3>
            <p>Подберём идеальное место для вашего торжества — от камерных залов до больших ресторанов.</p>
        </div>
    </div>

    <div class="advantage-card advantage-card-2">
        <div class="advantage-card-overlay"></div>
        <div class="advantage-card-content">
            <div class="advantage-card-icon"></div>
            <h3>Летние и закрытые веранды</h3>
            <p>Организуем банкет на свежем воздухе или в уютной закрытой веранде в любое время года.</p>
        </div>
    </div>
</section>
<!-- ФУТЕР -->
<!-- ФУТЕР -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <p>© 2025 Банкетам.Нет</p>
        </div>

        <div class="footer-section">
            <div class="footer-social">
                <a href="#" class="social-icon">
                    <img src="img/иконка.png" alt="VK">
                </a>
              
            </div>
        </div>
    </div>
</footer>
<script>
const slides = document.querySelectorAll('.slide');
const next = document.querySelector('.next');
const prev = document.querySelector('.prev');

let current = 0;

function showSlide(index){
    slides.forEach(slide => slide.classList.remove('active'));
    slides[index].classList.add('active');
}

next.addEventListener('click', () => {
    current++;
    if(current >= slides.length){
        current = 0;
    }
    showSlide(current);
});

prev.addEventListener('click', () => {
    current--;
    if(current < 0){
        current = slides.length - 1;
    }
    showSlide(current);
});

setInterval(() => {
    current++;
    if(current >= slides.length){
        current = 0;
    }
    showSlide(current);
}, 3000);
</script>

</body>
</html>