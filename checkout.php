<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$cart_items = [];
$total = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
while ($row = mysqli_fetch_assoc($result)) {
    $row['quantity'] = $_SESSION['cart'][$row['id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $order_number = 'ORD-' . time() . '-' . rand(100, 999);
    
    $query = "INSERT INTO orders (user_id, order_number, total, status, delivery_address, phone) 
              VALUES ($user_id, '$order_number', $total, 'new', '$delivery_address', '$phone')";
    mysqli_query($conn, $query);
    $order_id = mysqli_insert_id($conn);
    
    foreach ($cart_items as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                             VALUES ($order_id, $product_id, $quantity, $price)");
    }
    
    unset($_SESSION['cart']);
    
    header('Location: order_success.php?order_id=' . $order_id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Оформление заказа</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .checkout-container h1 {
            margin-bottom: 30px;
        }
        .order-summary {
            background: #F6F8F4;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
        }
        .order-summary table {
            width: 100%;
        }
        .order-summary th, .order-summary td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #DDE6D8;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #DDE6D8;
            border-radius: 12px;
            font-family: 'Cormorant', serif;
            font-size: 16px;
        }
        .total {
            text-align: right;
            font-size: 20px;
            font-weight: 700;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #DDE6D8;
        }
        .btn-submit {
            width: 100%;
            margin-top: 20px;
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
            <a href="logout.php">Выйти</a>
            <a href="profile.php">Избранное</a>
            <a href="cart.php" class="cart-link">Корзина</a>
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
            <li><a href="logout.php">Выйти</a></li>
            <li><a href="profile.php">Избранное</a></li>
            <li><a href="cart.php">Корзина</a></li>
        </ul>
    </div>
</header>

<main>
    <div class="container">
        <div class="checkout-container">
            <h1 class="section__title">Оформление заказа</h1>
            
            <div class="order-summary">
                <h3>Ваш заказ</h3>
                <table>
                    <thead>
                        <tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['price'], 0, ',', ' ') ?> ₽</td>
                            <td><?= number_format($item['subtotal'], 0, ',', ' ') ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="total">
                    Итого: <?= number_format($total, 0, ',', ' ') ?> ₽
                </div>
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <label for="address">Адрес доставки</label>
                    <textarea id="address" name="address" rows="3" required placeholder="г. Москва, ул. Зелёная, д. 10, кв. 1"></textarea>
                </div>
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+7 (999) 123-45-67">
                </div>
                <button type="submit" class="btn btn--primary btn-submit">Подтвердить заказ</button>
            </form>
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
</script>
</body>
</html>