<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Контакты</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .contacts-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .contacts-info {
            background-color: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .contacts-info h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 20px;
            color: #37494A;
        }
        .contacts-list {
            list-style: none;
        }
        .contacts-list li {
            margin-bottom: 15px;
            font-size: 18px;
            color: #37494A;
        }
        .work-hours {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #DDE6D8;
        }
        .work-hours h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            margin-bottom: 15px;
            color: #37494A;
        }
        .map-container {
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            min-height: 400px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        #map {
            width: 100%;
            height: 450px;
        }
        @media (max-width: 768px) {
            .contacts-wrapper {
                grid-template-columns: 1fr;
            }
            #map {
                height: 350px;
            }
        }
    </style>
    <script src="https://api-maps.yandex.ru/2.1/?apikey=e37788f2-cf7e-486a-95fa-f6259f91e33b&lang=ru_RU"></script>
</head>
<body>

<header class="header">
    <div class="container header__container">
        <div class="logo">
            <a href="index.php">
                <img src="img/logo.png" class="logo__img">
                <span class="logo__text">GreenLeaf</span>
            </a>
        </div>
        <nav class="nav">
            <ul class="nav__list">
                <li><a href="index.php" class="nav__link">Главная</a></li>
                <li><a href="catalog.php" class="nav__link">Каталог</a></li>
                <li><a href="care.php" class="nav__link">Уход</a></li>
                <li><a href="delivery.php" class="nav__link">Доставка</a></li>
                <li><a href="reviews.php" class="nav__link">Отзывы</a></li>
                <li><a href="contacts.php" class="nav__link">Контакты</a></li>
            </ul>
        </nav>
        <div class="header__actions">
            <a href="login.php">Вход</a>
            <a href="profile.php">Избранное</a>
            <a href="cart.php" class="cart-link">Корзина <span class="cart-count">0</span></a>
            <button class="burger">Меню</button>
        </div>
    </div>
    <div class="mobile-menu">
        <ul class="mobile-menu__list">
            <li><a href="index.php">Главная</a></li>
            <li><a href="catalog.php">Каталог</a></li>
            <li><a href="care.php">Уход</a></li>
            <li><a href="delivery.php">Доставка</a></li>
            <li><a href="reviews.php">Отзывы</a></li>
            <li><a href="contacts.php">Контакты</a></li>
            <li><a href="login.php">Вход</a></li>
            <li><a href="profile.php">Избранное</a></li>
            <li><a href="cart.php">Корзина</a></li>
        </ul>
    </div>
</header>

<main>
    <div class="container">
        <h1 class="section__title">Контакты</h1>

        <div class="contacts-wrapper">
            <div class="contacts-info">
                <h2>Наши контакты</h2>
                <ul class="contacts-list">
                    <li>📍 г. Москва, ул. Зелёная, д. 10</li>
                    <li>📞 +7 (999) 123-45-67</li>
                    <li>✉ info@greenleaf.ru</li>
                    <li>🌿 greenleaf.ru</li>
                </ul>
                <div class="work-hours">
                    <h3>Режим работы</h3>
                    <p>Понедельник – Воскресенье: 10:00 – 20:00</p>
                    <p>Без выходных</p>
                </div>
            </div>

            <div class="map-container">
                <div id="map"></div>
            </div>
        </div>
    </div>
</main>

<footer class="footer">
    <div class="container footer__container">
        <div class="footer__col">
            <div class="footer__logo"><img src="img/logo.png" class="footer__logo-img"><span class="footer__logo-text">GreenLeaf</span></div>
            <p class="footer__desc">Комнатные растения с доставкой</p>
            <p class="footer__slogan">Nature at your home</p>
        </div>
        <div class="footer__col">
            <h4 class="footer__title">Разделы</h4>
            <ul class="footer__list">
                <li><a href="index.php">Главная</a></li>
                <li><a href="catalog.php">Каталог</a></li>
                <li><a href="care.php">Уход</a></li>
                <li><a href="delivery.php">Доставка</a></li>
                <li><a href="reviews.php">Отзывы</a></li>
                <li><a href="contacts.php">Контакты</a></li>
            </ul>
        </div>
        <div class="footer__col">
            <h4 class="footer__title">Контакты</h4>
            <ul class="footer__list">
                <li>📞 +7 (999) 123-45-67</li>
                <li>✉ info@greenleaf.ru</li>
                <li>🌿 greenleaf.ru</li>
                <li>🕙 10:00–20:00 ежедневно</li>
            </ul>
        </div>
        <div class="footer__col">
            <h4 class="footer__title">Мы в соцсетях</h4>
            <div class="footer__social">
                <a href="#" class="social-link">Telegram</a>
                <a href="#" class="social-link">VK</a>
                <a href="#" class="social-link">Instagram</a>
            </div>
        </div>
    </div>
    <div class="footer__bottom"><p>© 2026 GreenLeaf. Все права защищены.</p></div>
</footer>

<script>
    const burger = document.querySelector('.burger');
    const mobileMenu = document.querySelector('.mobile-menu');
    burger.addEventListener('click', function() {
        mobileMenu.classList.toggle('active');
    });

    ymaps.ready(init);

    function init() {
        var myMap = new ymaps.Map('map', {
            center: [55.490840, 37.542761],
            zoom: 17,
            controls: ['zoomControl', 'fullscreenControl']
        });

        var myPlacemark = new ymaps.Placemark([55.490840, 37.542761], {
            hintContent: 'GreenLeaf',
            balloonContent: 'Зелёная улица, 10, Щербинка, Москва'
        }, {
            preset: 'islands#redIcon'
        });

        myMap.geoObjects.add(myPlacemark);
    }
</script>
</body>
</html>