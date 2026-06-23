<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Каталог</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
        <h1 class="section__title">Каталог растений</h1>
        <div class="catalog-wrapper">
            <aside class="filters">
                <h3 class="filters__title">Фильтры</h3>
                <div class="filter-group">
                    <h4>Категории</h4>
                    <ul>
                        <li><a href="catalog.php">Все</a></li>
                        <?php
                        $cats = mysqli_query($conn, "SELECT * FROM categories");
                        while ($cat = mysqli_fetch_assoc($cats)):
                        ?>
                        <li><a href="catalog.php?cat=<?= $cat['id'] ?>"><?= $cat['name'] ?></a></li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                <div class="filter-group">
                    <h4>Сложность ухода</h4>
                    <ul>
                        <li><a href="catalog.php?care=easy">Для начинающих</a></li>
                        <li><a href="catalog.php?care=medium">Средний</a></li>
                        <li><a href="catalog.php?care=hard">Профессиональный</a></li>
                    </ul>
                </div>
                <a href="catalog.php" class="btn btn--outline" style="width:100%">Сбросить</a>
            </aside>

            <div class="catalog-content">
                <div class="products-grid">
                    <?php
                    // Пагинация
                    $limit = 9;
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $offset = ($page - 1) * $limit;

                    $where = "";
                    if (isset($_GET['cat'])) {
                        $cat_id = (int)$_GET['cat'];
                        $where = "WHERE category_id = $cat_id";
                    } elseif (isset($_GET['care'])) {
                        $care = mysqli_real_escape_string($conn, $_GET['care']);
                        $where = "WHERE care_difficulty = '$care'";
                    }

                    $total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products $where");
                    $total_row = mysqli_fetch_assoc($total_result);
                    $total_products = $total_row['total'];
                    $total_pages = ceil($total_products / $limit);

                    $products = mysqli_query($conn, "SELECT * FROM products $where ORDER BY created_at DESC LIMIT $offset, $limit");

                    if (mysqli_num_rows($products) > 0) {
                        while ($row = mysqli_fetch_assoc($products)):
                    ?>
                    <div class="product-card">
                        <a href="product.php?id=<?= $row['id'] ?>" style="text-decoration:none;color:inherit;">
                            <img src="img/<?= $row['image'] ?>" class="product-card__image">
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
                    <?php
                        endwhile;
                    } else {
                        echo '<p>Нет товаров в этой категории</p>';
                    }
                    ?>
                </div>

                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page-1 ?><?= isset($_GET['cat']) ? '&cat='.$_GET['cat'] : '' ?><?= isset($_GET['care']) ? '&care='.$_GET['care'] : '' ?>">« Назад</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?><?= isset($_GET['cat']) ? '&cat='.$_GET['cat'] : '' ?><?= isset($_GET['care']) ? '&care='.$_GET['care'] : '' ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page+1 ?><?= isset($_GET['cat']) ? '&cat='.$_GET['cat'] : '' ?><?= isset($_GET['care']) ? '&care='.$_GET['care'] : '' ?>">Вперёд »</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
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