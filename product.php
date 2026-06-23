<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die('Товар не найден');
}

$reviews = mysqli_query($conn, "SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $id AND r.is_approved = 1 ORDER BY r.created_at DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - <?= htmlspecialchars($product['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin: 50px 0;
        }
        .product-gallery__main img {
            width: 100%;
            border-radius: 20px;
        }
        .product-gallery__thumbs {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        .product-gallery__thumbs img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .product-gallery__thumbs img:hover {
            border-color: #C9BFA6;
        }
        .product-info__title {
            font-size: 32px;
            margin-bottom: 15px;
            color: #37494A;
        }
        .product-info__price {
            font-size: 28px;
            font-weight: 700;
            color: #37494A;
            margin-bottom: 10px;
        }
        .product-info__old-price {
            font-size: 18px;
            text-decoration: line-through;
            color: #B0C0B0;
            margin-left: 10px;
        }
        .product-info__rating {
            margin: 15px 0;
            color: #C9BFA6;
            font-size: 18px;
        }
        .product-info__care {
            display: inline-block;
            padding: 5px 15px;
            background-color: #F6F8F4;
            border-radius: 20px;
            margin: 15px 0;
            font-size: 14px;
            color: #37494A;
        }
        .product-info__stock {
            margin: 10px 0;
            color: #C9BFA6;
            font-weight: 500;
        }
        .product-info__actions {
            display: flex;
            gap: 15px;
            margin: 25px 0;
        }
        .product-description {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #DDE6D8;
        }
        .product-description h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #37494A;
        }
        .reviews-block {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #DDE6D8;
        }
        .reviews-block h3 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #37494A;
        }
        .review-card {
            background-color: white;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .review-card__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .review-card__name {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            color: #37494A;
        }
        .review-card__rating {
            color: #C9BFA6;
            font-size: 16px;
        }
        .review-card__date {
            font-size: 12px;
            color: #37494A;
            margin-bottom: 10px;
        }
        .review-form {
            margin-top: 30px;
            background-color: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .review-form h4 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #37494A;
        }
        .review-form select,
        .review-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #DDE6D8;
            border-radius: 12px;
            font-family: 'Cormorant', serif;
            font-size: 16px;
        }
        .rating-select {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            align-items: center;
        }
        .rating-select span {
            font-size: 24px;
            cursor: pointer;
            color: #ccc;
        }
        .rating-select span.active {
            color: #C9BFA6;
        }
        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 30px;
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
    <div class="container">
        <div class="product-detail">
            <div class="product-gallery">
                <div class="product-gallery__main">
                    <img src="img/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" id="mainImage">
                </div>
                <div class="product-gallery__thumbs">
                    <img src="img/<?= $product['image'] ?>" alt="Фото 1" onclick="changeImage(this.src)">
                    <?php
                    for ($i = 2; $i <= 3; $i++) {
                        $additional_image = 'img/' . pathinfo($product['image'], PATHINFO_FILENAME) . $i . '.jpg';
                        if (file_exists($additional_image)) {
                            echo '<img src="' . $additional_image . '" alt="Фото ' . $i . '" onclick="changeImage(this.src)">';
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="product-info">
                <h1 class="product-info__title"><?= $product['name'] ?></h1>
                <div class="product-info__price">
                    <?= number_format($product['price'], 0, ',', ' ') ?> ₽
                    <?php if ($product['discount_price'] > 0): ?>
                        <span class="product-info__old-price"><?= number_format($product['discount_price'], 0, ',', ' ') ?> ₽</span>
                    <?php endif; ?>
                </div>
                <div class="product-info__rating">
                    ★★★★★ (4.8)
                </div>
                <div class="product-info__care">
                    🌿 Сложность ухода: <?= $product['care_difficulty'] ?>
                </div>
                <div class="product-info__stock">
                    ✅ В наличии: <?= $product['stock'] ?> шт
                </div>
                <div class="product-info__actions">
                    <button class="btn btn--primary" onclick="addToCart(<?= $product['id'] ?>)">В корзину</button>
                    <button class="btn btn--outline" onclick="addToFavorites(<?= $product['id'] ?>)">♥ В избранное</button>
                </div>
            </div>
        </div>

        <div class="product-description">
            <h3>Описание</h3>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        </div>

        <div class="reviews-block">
            <h3>Отзывы (<?= mysqli_num_rows($reviews) ?>)</h3>
            <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
            <div class="review-card">
                <div class="review-card__header">
                    <span class="review-card__name"><?= htmlspecialchars($review['name']) ?></span>
                    <span class="review-card__rating">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?= $i <= $review['rating'] ? '★' : '☆' ?>
                        <?php endfor; ?>
                    </span>
                </div>
                <div class="review-card__date"><?= date('d.m.Y', strtotime($review['created_at'])) ?></div>
                <p><?= htmlspecialchars($review['text']) ?></p>
            </div>
            <?php endwhile; ?>

            <div class="review-form">
                <h4>Оставить отзыв</h4>
                <form method="POST" action="add_review.php">
                    <select name="product_id" required>
                        <option value="<?= $product['id'] ?>" selected><?= $product['name'] ?></option>
                    </select>
                    <div class="rating-select">
                        <span>Оценка: </span>
                        <span data-rating="1">★</span>
                        <span data-rating="2">★</span>
                        <span data-rating="3">★</span>
                        <span data-rating="4">★</span>
                        <span data-rating="5">★</span>
                    </div>
                    <textarea name="text" placeholder="Ваш отзыв..." rows="4" required></textarea>
                    <input type="hidden" name="rating" id="rating" value="5">
                    <button type="submit" class="btn btn--primary">Отправить отзыв</button>
                </form>
                <p style="font-size: 12px; margin-top: 10px;">Отзывы проходят модерацию перед публикацией.</p>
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
    burger.addEventListener('click', () => mobileMenu.classList.toggle('active'));

    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }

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

    const stars = document.querySelectorAll('.rating-select span[data-rating]');
    const ratingInput = document.getElementById('rating');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            ratingInput.value = rating;
            stars.forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            for (let i = 1; i < rating; i++) {
                document.querySelector('.rating-select span[data-rating="' + i + '"]').classList.add('active');
            }
        });
    });
    if (document.querySelector('.rating-select span[data-rating="5"]')) {
        document.querySelector('.rating-select span[data-rating="5"]').classList.add('active');
    }
</script>
</body>
</html>