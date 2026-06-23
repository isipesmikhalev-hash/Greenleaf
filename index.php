<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Главная</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero {
            position: relative;
            height: 600px;
            overflow: hidden;
        }
        .slides {
            position: relative;
            height: 100%;
        }
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }
        .slide.active {
            opacity: 1;
        }
        .slide1 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('img/slide1.jpg');
            background-size: cover;
            background-position: center;
        }
        .slide2 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('img/slide2.jpg');
            background-size: cover;
            background-position: center;
        }
        .slide3 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('img/slide3.jpg');
            background-size: cover;
            background-position: center;
        }
        .hero__content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            z-index: 10;
            width: 100%;
            padding: 0 20px;
        }
        .hero__title {
            font-size: 52px;
            margin-bottom: 15px;
        }
        .hero__subtitle {
            font-size: 22px;
            margin-bottom: 30px;
        }
        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.3);
            color: white;
            border: none;
            font-size: 30px;
            padding: 10px 15px;
            cursor: pointer;
            z-index: 20;
            border-radius: 50%;
        }
        .slider-prev {
            left: 20px;
        }
        .slider-next {
            right: 20px;
        }
        .dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 20;
        }
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
        }
        .dot.active {
            background: white;
        }
        .about {
            padding: 60px 0;
            background: white;
        }
        .about__wrapper {
            display: flex;
            gap: 50px;
            align-items: center;
            flex-wrap: wrap;
        }
        .about__image {
            flex: 0.5;
            max-width: 30%;
        }
        .about__image img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 20px;
            display: block;
        }
        .about__content {
            flex: 1;
        }
        .about__title {
            font-size: 32px;
            margin-bottom: 20px;
            color: #37494A;
        }
        .about__text {
            margin-bottom: 20px;
            font-size: 18px;
            color: #37494A;
        }
        .features {
            padding: 50px 0;
            background: #F6F8F4;
        }
        .features__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }
        .feature {
            background: white;
            padding: 30px;
            border-radius: 20px;
        }
        .sale-banner {
            background: #C9BFA6;
            color: #37494A;
            text-align: center;
            padding: 40px;
            border-radius: 20px;
            margin: 40px 0;
        }
        .sale-banner .btn {
            background-color: #37494A;
            color: white;
        }
        @media (max-width: 768px) {
            .hero { height: 400px; }
            .hero__title { font-size: 32px; }
            .about__wrapper { flex-direction: column; }
            .about__image {
                max-width: 100%;
            }
            .about__image img {
                max-width: 100%;
            }
        }
    </style>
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
    <section class="hero">
        <div class="slides">
            <div class="slide slide1 active"></div>
            <div class="slide slide2"></div>
            <div class="slide slide3"></div>
        </div>
        <div class="hero__content">
            <h1 class="hero__title">Комнатные растения с доставкой</h1>
            <p class="hero__subtitle">Природа у тебя дома</p>
            <a href="catalog.php" class="btn btn--primary">В каталог</a>
        </div>
        <button class="slider-btn slider-prev" id="prevBtn">❮</button>
        <button class="slider-btn slider-next" id="nextBtn">❯</button>
        <div class="dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </section>

    <section class="about">
        <div class="container">
            <div class="about__wrapper">
                <div class="about__image">
                    <img src="img/about.jpg" alt="О нас">
                </div>
                <div class="about__content">
                    <h2 class="about__title">О нас</h2>
                    <p class="about__text">GreenLeaf — это интернет-магазин здоровых и красивых комнатных растений. Мы отбираем только качественные экземпляры, которые радуют своих владельцев долгие годы.</p>
                    <p class="about__text">Наша цель — сделать природу ближе к каждому дому. Мы помогаем подобрать растение под ваш интерьер и уровень освещения, а также даём советы по уходу.</p>
                    <a href="catalog.php" class="btn btn--primary">Смотреть каталог</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="sale-banner">
            <h2>Скидка 20% на первый заказ</h2>
            <p>Промокод: GREEN20 при заказе от 1500 рублей</p>
            <a href="catalog.php" class="btn">Выбрать растения</a>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <h2 class="section__title">Новинки</h2>
            <div class="products-grid">
                <?php
                $new = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
                while ($row = mysqli_fetch_assoc($new)):
                ?>
                <div class="product-card">
                    <a href="product.php?id=<?= $row['id'] ?>" style="text-decoration:none;color:inherit;">
                        <img src="img/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" class="product-card__image">
                        <div class="product-card__info">
                            <h3 class="product-card__title"><?= $row['name'] ?></h3>
                            <div class="product-card__price"><?= number_format($row['price'], 0, ',', ' ') ?> ₽</div>
                            <div class="product-card__actions">
                                <button class="btn--cart" onclick="addToCart(<?= $row['id'] ?>)">В корзину</button>
                                <button class="fav-btn" onclick="addToFavorites(<?= $row['id'] ?>)">♥</button>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="features__grid">
                <div class="feature">
                    <div class="feature__icon"></div>
                    <h3 class="feature__title">Здоровые растения</h3>
                    <p>Только качественные экземпляры из проверенных питомников</p>
                </div>
                <div class="feature">
                    <div class="feature__icon"></div>
                    <h3 class="feature__title">Быстрая доставка</h3>
                    <p>По Москве за 1-2 дня, по России от 3 дней</p>
                </div>
                <div class="feature">
                    <div class="feature__icon"></div>
                    <h3 class="feature__title">Поддержка</h3>
                    <p>Поможем с выбором и дадим советы по уходу</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section__title">Популярные растения</h2>
            <div class="products-grid">
                <?php
                $popular = mysqli_query($conn, "SELECT * FROM products ORDER BY popularity DESC LIMIT 4");
                while ($row = mysqli_fetch_assoc($popular)):
                ?>
                <div class="product-card">
                    <a href="product.php?id=<?= $row['id'] ?>" style="text-decoration:none;color:inherit;">
                        <img src="img/<?= $row['image'] ?>" alt="<?= $row['name'] ?>" class="product-card__image">
                        <div class="product-card__info">
                            <h3 class="product-card__title"><?= $row['name'] ?></h3>
                            <div class="product-card__price"><?= number_format($row['price'], 0, ',', ' ') ?> ₽</div>
                            <div class="product-card__actions">
                                <button class="btn--cart" onclick="addToCart(<?= $row['id'] ?>)">В корзину</button>
                                <button class="fav-btn" onclick="addToFavorites(<?= $row['id'] ?>)">♥</button>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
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
            <ul class="footer__list"><li><a href="index.php">Главная</a></li><li><a href="catalog.php">Каталог</a></li><li><a href="care.php">Уход</a></li><li><a href="delivery.php">Доставка</a></li><li><a href="reviews.php">Отзывы</a></li><li><a href="contacts.php">Контакты</a></li></ul>
        </div>
        <div class="footer__col">
            <h4 class="footer__title">Контакты</h4>
            <ul class="footer__list"><li>📞 +7 (999) 123-45-67</li><li>✉ info@greenleaf.ru</li><li>🌿 greenleaf.ru</li><li>🕙 10:00–20:00 ежедневно</li></ul>
        </div>
        <div class="footer__col">
            <h4 class="footer__title">Мы в соцсетях</h4>
            <div class="footer__social"><a href="#" class="social-link">Telegram</a><a href="#" class="social-link">VK</a><a href="#" class="social-link">Instagram</a></div>
        </div>
    </div>
    <div class="footer__bottom"><p>© 2026 GreenLeaf. Все права защищены.</p></div>
</footer>

<script>
    const burger = document.querySelector('.burger');
    const mobileMenu = document.querySelector('.mobile-menu');
    burger.addEventListener('click', () => mobileMenu.classList.toggle('active'));

    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');

    function showSlide(i) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[i].classList.add('active');
        dots[i].classList.add('active');
    }

    document.getElementById('nextBtn')?.addEventListener('click', () => {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    });

    document.getElementById('prevBtn')?.addEventListener('click', () => {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    });

    dots.forEach((d, i) => d.addEventListener('click', () => {
        currentSlide = i;
        showSlide(currentSlide);
    }));

    setInterval(() => {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }, 5000);

    function addToCart(productId) {
        fetch('cart.php?add=' + productId)
            .then(() => {
                fetch('cart_count.php')
                    .then(res => res.text())
                    .then(count => {
                        document.querySelectorAll('.cart-count').forEach(el => {
                            el.textContent = count;
                        });
                    });
            });
    }

    function addToFavorites(productId) {
        fetch('favorites.php?add=' + productId)
            .then(() => {
                alert('Товар добавлен в избранное');
            });
    }
</script>
</body>
</html>