<?php
require_once 'db.php';

$reviews = mysqli_query($conn, "SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.is_approved = 1 ORDER BY r.created_at DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Отзывы</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .reviews-list {
            max-width: 800px;
            margin: 0 auto;
        }
        .review-card {
            background-color: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
            font-size: 18px;
        }
        .review-card__date {
            font-size: 13px;
            color: #37494A;
            margin-bottom: 10px;
        }
        .review-form {
            max-width: 800px;
            margin: 40px auto 0;
            background-color: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .review-form h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 22px;
            margin-bottom: 20px;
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
        <h1 class="section__title">Отзывы наших покупателей</h1>

        <div class="reviews-list">
            <?php while ($row = mysqli_fetch_assoc($reviews)): ?>
            <div class="review-card">
                <div class="review-card__header">
                    <span class="review-card__name"><?= htmlspecialchars($row['name']) ?></span>
                    <span class="review-card__rating">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?= $i <= $row['rating'] ? '★' : '☆' ?>
                        <?php endfor; ?>
                    </span>
                </div>
                <div class="review-card__date"><?= date('d.m.Y', strtotime($row['created_at'])) ?></div>
                <p><?= htmlspecialchars($row['text']) ?></p>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="review-form">
            <h3>Оставить отзыв</h3>
            <form method="POST" action="add_review.php">
                <select name="product_id" required>
                    <option value="">Выберите товар</option>
                    <?php
                    $products = mysqli_query($conn, "SELECT id, name FROM products");
                    while ($p = mysqli_fetch_assoc($products)):
                    ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                    <?php endwhile; ?>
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
            <p style="font-size: 13px; margin-top: 15px;">Отзывы проходят модерацию перед публикацией.</p>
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

    const stars = document.querySelectorAll('.rating-select span[data-rating]');
    const ratingInput = document.getElementById('rating');

    stars.forEach(function(star) {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            ratingInput.value = rating;
            stars.forEach(function(s) {
                s.classList.remove('active');
            });
            this.classList.add('active');
            for (let i = 1; i < rating; i++) {
                document.querySelector('.rating-select span[data-rating="' + i + '"]').classList.add('active');
            }
        });
    });
    document.querySelector('.rating-select span[data-rating="5"]').classList.add('active');
</script>
</body>
</html>