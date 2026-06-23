<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_result);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    mysqli_query($conn, "UPDATE users SET name = '$name', email = '$email' WHERE id = $user_id");
    $_SESSION['user_name'] = $name;
    $user_result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
    $user = mysqli_fetch_assoc($user_result);
    $success = 'Профиль обновлён';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (password_verify($old_password, $user['password_hash'])) {
        if ($new_password === $confirm_password && strlen($new_password) >= 5 && preg_match('/[A-Za-z]/', $new_password) && preg_match('/[0-9]/', $new_password)) {
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password_hash = '$new_hash' WHERE id = $user_id");
            $pass_success = 'Пароль успешно изменён';
        } else {
            $pass_error = 'Новый пароль не совпадает или не соответствует требованиям';
        }
    } else {
        $pass_error = 'Неверный старый пароль';
    }
}

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
$favorites = mysqli_query($conn, "SELECT p.* FROM favorites f JOIN products p ON f.product_id = p.id WHERE f.user_id = $user_id");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Личный кабинет</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            border-bottom: 2px solid #DDE6D8;
            padding-bottom: 15px;
        }
        .tab-btn {
            padding: 10px 25px;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #37494A;
            transition: all 0.3s;
            border-radius: 30px;
        }
        .tab-btn:hover {
            color: #C9BFA6;
        }
        .tab-btn.active {
            background-color: #C9BFA6;
            color: #37494A;
        }
        .tab-content {
            display: none;
            background-color: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .tab-content.active {
            display: block;
        }
        .welcome-message {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #DDE6D8;
        }
        .welcome-message h2 {
            font-size: 22px;
            color: #37494A;
        }
        .order-table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-table th,
        .order-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #DDE6D8;
        }
        .order-table th {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            background-color: #F6F8F4;
            color: #37494A;
        }
        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-delivered {
            background-color: #C9BFA6;
            color: #37494A;
        }
        .status-processing {
            background-color: #D4A373;
            color: white;
        }
        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .favorite-item {
            background-color: #F6F8F4;
            border-radius: 12px;
            overflow: hidden;
        }
        .favorite-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .favorite-item__info {
            padding: 12px;
        }
        .favorite-item__title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            margin-bottom: 5px;
            color: #37494A;
        }
        .favorite-item__price {
            color: #C9BFA6;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .profile-form .form-group {
            margin-bottom: 20px;
        }
        .profile-form label {
            display: block;
            margin-bottom: 8px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            color: #37494A;
        }
        .profile-form input {
            width: 100%;
            max-width: 350px;
            padding: 12px;
            border: 1px solid #DDE6D8;
            border-radius: 30px;
            font-family: 'Cormorant', serif;
            font-size: 16px;
            background-color: #F6F8F4;
        }
        .btn-save {
            margin-top: 10px;
        }
        .logout-link {
            display: inline-block;
            margin-top: 20px;
            color: #c0392b;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .order-table {
                font-size: 12px;
            }
            .order-table th,
            .order-table td {
                padding: 8px;
            }
            .favorites-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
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
            <a href="logout.php">Выйти</a>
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
            <li><a href="logout.php">Выйти</a></li>
            <li><a href="profile.php">Избранное</a></li>
            <li><a href="cart.php">Корзина</a></li>
        </ul>
    </div>
</header>

<main>
    <div class="container">
        <h1 class="section__title">Личный кабинет</h1>
        
        <div class="welcome-message">
            <h2>Здравствуйте, <?= htmlspecialchars($user['name']) ?>!</h2>
        </div>

        <div class="profile-tabs">
            <button class="tab-btn active" data-tab="orders">Мои заказы</button>
            <button class="tab-btn" data-tab="favorites">Избранное</button>
            <button class="tab-btn" data-tab="profile">Настройки профиля</button>
            <button class="tab-btn" data-tab="password">Сменить пароль</button>
        </div>

        <div class="tab-content active" id="tab-orders">
            <?php if (mysqli_num_rows($orders) > 0): ?>
            <table class="order-table">
                <thead>
                    <tr><th>№ заказа</th><th>Дата</th><th>Сумма</th><th>Статус</th><th>Детали</th></tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td><?= $order['order_number'] ?></td>
                        <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                        <td><?= number_format($order['total'], 0, ',', ' ') ?> ₽</td>
                        <td><span class="status status-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
                        <td><a href="#" style="color:#C9BFA6">Подробнее</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align:center; padding:40px;">У вас пока нет заказов</p>
            <?php endif; ?>
        </div>

        <div class="tab-content" id="tab-favorites">
            <?php if (mysqli_num_rows($favorites) > 0): ?>
            <div class="favorites-grid">
                <?php while ($fav = mysqli_fetch_assoc($favorites)): ?>
                <div class="favorite-item">
                    <a href="product.php?id=<?= $fav['id'] ?>" style="text-decoration:none;color:inherit;">
                        <img src="img/<?= $fav['image'] ?>" alt="<?= $fav['name'] ?>">
                        <div class="favorite-item__info">
                            <div class="favorite-item__title"><?= $fav['name'] ?></div>
                            <div class="favorite-item__price"><?= number_format($fav['price'], 0, ',', ' ') ?> ₽</div>
                            <button class="btn--cart" style="width:100%">В корзину</button>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <p style="text-align:center; padding:40px;">Список избранного пуст</p>
            <?php endif; ?>
        </div>

        <div class="tab-content" id="tab-profile">
            <?php if (isset($success)): ?>
                <div class="success"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST" class="profile-form">
                <div class="form-group">
                    <label for="name">Имя</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <button type="submit" name="update_profile" class="btn btn--primary btn-save">Сохранить изменения</button>
            </form>
        </div>

        <div class="tab-content" id="tab-password">
            <?php if (isset($pass_success)): ?>
                <div class="success"><?= $pass_success ?></div>
            <?php endif; ?>
            <?php if (isset($pass_error)): ?>
                <div class="error"><?= $pass_error ?></div>
            <?php endif; ?>
            <form method="POST" class="profile-form">
                <div class="form-group">
                    <label for="old_password">Старый пароль</label>
                    <input type="password" id="old_password" name="old_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">Новый пароль</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Подтверждение пароля</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" name="change_password" class="btn btn--primary btn-save">Сменить пароль</button>
            </form>
        </div>
        
        <a href="logout.php" class="logout-link">Выйти из аккаунта</a>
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

    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    tabBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const tabId = this.dataset.tab;
            tabBtns.forEach(function(b) {
                b.classList.remove('active');
            });
            tabContents.forEach(function(c) {
                c.classList.remove('active');
            });
            this.classList.add('active');
            document.getElementById('tab-' + tabId).classList.add('active');
        });
    });
</script>
</body>
</html>