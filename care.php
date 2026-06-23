<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Уход за растениями</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .article-card {
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .article-card:hover {
            transform: translateY(-4px);
        }
        .article-card__image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .article-card__info {
            padding: 20px;
        }
        .article-card__title {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #37494A;
        }
        .article-card__date {
            color: #C9BFA6;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .article-card__excerpt {
            margin-bottom: 15px;
            color: #37494A;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: white;
            max-width: 600px;
            width: 90%;
            padding: 30px;
            border-radius: 24px;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            cursor: pointer;
            color: #37494A;
        }
        .modal-close:hover {
            color: #C9BFA6;
        }
        .modal-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 15px;
            color: #37494A;
            padding-right: 30px;
        }
        .modal-date {
            color: #C9BFA6;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .modal-text {
            line-height: 1.6;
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
        <h1 class="section__title">Советы по уходу</h1>

        <div class="articles-grid">
            <!-- Статья 1: Полив -->
            <div class="article-card">
                <img src="img/care-watering.jpg" alt="Полив" class="article-card__image" onerror="this.src='https://via.placeholder.com/300x200?text=Полив'">
                <div class="article-card__info">
                    <h3 class="article-card__title">Как правильно поливать растения</h3>
                    <div class="article-card__date">15 мая 2026</div>
                    <p class="article-card__excerpt">Полив — один из самых важных этапов ухода. Рассказываем, как не залить и не пересушить зелёных питомцев.</p>
                    <button class="btn btn--dark" style="padding: 6px 20px;" onclick="openModal('modal1')">Читать далее</button>
                </div>
            </div>

            <!-- Статья 2: Освещение -->
            <div class="article-card">
                <img src="img/care-light.jpg" alt="Освещение" class="article-card__image" onerror="this.src='https://via.placeholder.com/300x200?text=Освещение'">
                <div class="article-card__info">
                    <h3 class="article-card__title">Освещение для растений</h3>
                    <div class="article-card__date">10 мая 2026</div>
                    <p class="article-card__excerpt">Какие растения любят солнце, а какие лучше поставить в тень? Разбираемся в тонкостях освещения.</p>
                    <button class="btn btn--dark" style="padding: 6px 20px;" onclick="openModal('modal2')">Читать далее</button>
                </div>
            </div>

            <!-- Статья 3: Пересадка -->
            <div class="article-card">
                <img src="img/care-transplant.jpg" alt="Пересадка" class="article-card__image" onerror="this.src='https://via.placeholder.com/300x200?text=Пересадка'">
                <div class="article-card__info">
                    <h3 class="article-card__title">Когда и как пересаживать</h3>
                    <div class="article-card__date">5 мая 2026</div>
                    <p class="article-card__excerpt">Признаки того, что растению нужен новый горшок, и пошаговая инструкция по пересадке.</p>
                    <button class="btn btn--dark" style="padding: 6px 20px;" onclick="openModal('modal3')">Читать далее</button>
                </div>
            </div>

            <!-- Статья 4: Удобрение -->
            <div class="article-card">
                <img src="img/care-fertilizer.jpg" alt="Удобрение" class="article-card__image" onerror="this.src='https://via.placeholder.com/300x200?text=Удобрение'">
                <div class="article-card__info">
                    <h3 class="article-card__title">Чем и как удобрять растения</h3>
                    <div class="article-card__date">28 апреля 2026</div>
                    <p class="article-card__excerpt">Правильный выбор удобрений и график подкормки для здорового роста.</p>
                    <button class="btn btn--dark" style="padding: 6px 20px;" onclick="openModal('modal4')">Читать далее</button>
                </div>
            </div>
        </div>
    </div>
</main>

<div id="modal1" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('modal1')">&times;</span>
        <h2 class="modal-title">Как правильно поливать растения</h2>
        <div class="modal-date">15 мая 2026</div>
        <div class="modal-text">
            <p>Полив — один из самых важных этапов ухода за комнатными растениями. Вот основные правила:</p>
            <ul>
                <li>Поливайте растения, когда верхний слой почвы (2-3 см) подсох.</li>
                <li>Используйте отстоянную воду комнатной температуры.</li>
                <li>Летом полив чаще, зимой — реже.</li>
                <li>Не заливайте растения — это приводит к загниванию корней.</li>
                <li>Для растений, которые любят влажность, опрыскивайте листья.</li>
            </ul>
            <p>Каждое растение индивидуально — изучите его потребности. Кактусы и суккуленты поливают редко, а папоротники любят влажную почву.</p>
        </div>
    </div>
</div>

<div id="modal2" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('modal2')">&times;</span>
        <h2 class="modal-title">Освещение для растений</h2>
        <div class="modal-date">10 мая 2026</div>
        <div class="modal-text">
            <p>Правильное освещение — залог здоровья растений. По потребности в свете растения делятся на:</p>
            <ul>
                <li><strong>Светолюбивые:</strong> кактусы, суккуленты, цитрусовые — им нужен южный подоконник.</li>
                <li><strong>Теневыносливые:</strong> сансевиерия, замиокулькас, хлорофитум — растут в полутени.</li>
                <li><strong>Рассеянный свет:</strong> большинство декоративнолиственных (монстера, фикус) — восточные и западные окна.</li>
            </ul>
            <p>Зимой используйте фитолампы для досветки. При недостатке света растения вытягиваются, листья мельчают и бледнеют.</p>
        </div>
    </div>
</div>

<div id="modal3" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('modal3')">&times;</span>
        <h2 class="modal-title">Когда и как пересаживать</h2>
        <div class="modal-date">5 мая 2026</div>
        <div class="modal-text">
            <p>Пересадка нужна, когда корни заполнили весь горшок. Признаки:</p>
            <ul>
                <li>Корни видны в дренажных отверстиях.</li>
                <li>Растение перестало расти.</li>
                <li>Земля быстро пересыхает.</li>
            </ul>
            <p><strong>Правила пересадки:</strong></p>
            <ul>
                <li>Новый горшок на 2-3 см больше старого.</li>
                <li>На дно укладывайте дренаж (керамзит).</li>
                <li>Лучшее время — весна.</li>
                <li>После пересадки не удобряйте 2-3 недели.</li>
            </ul>
        </div>
    </div>
</div>

<div id="modal4" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('modal4')">&times;</span>
        <h2 class="modal-title">Чем и как удобрять растения</h2>
        <div class="modal-date">28 апреля 2026</div>
        <div class="modal-text">
            <p>Удобрения помогают растениям расти здоровыми и красивыми.</p>
            <ul>
                <li><strong>Азот (N)</strong> — для роста листьев.</li>
                <li><strong>Фосфор (P)</strong> — для корней и цветения.</li>
                <li><strong>Калий (K)</strong> — для иммунитета.</li>
            </ul>
            <p><strong>Правила подкормки:</strong></p>
            <ul>
                <li>Удобряйте только в период роста (весна-лето).</li>
                <li>Не удобряйте больные и только что пересаженные растения.</li>
                <li>Следуйте инструкции на упаковке.</li>
                <li>Зимой подкормку сокращают до 1 раза в месяц.</li>
            </ul>
            <p>Для суккулентов и орхидей используйте специальные удобрения.</p>
        </div>
    </div>
</div>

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

    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    window.onclick = function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (event.target == modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
</script>
</body>
</html>