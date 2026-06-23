<?php
session_start();
require_once 'db.php';

if (!isset($_GET['admin']) || $_GET['admin'] !== '1') {
    die('Доступ запрещён. Используйте: /admin.php?admin=1');
}

$tables = ['users', 'categories', 'products', 'favorites', 'orders', 'order_items', 'reviews'];
$views = ['view_products_in_stock', 'view_products_by_category', 'view_products_by_care_difficulty', 'view_products_with_discount', 'view_products_popular'];

$current_table = isset($_GET['table']) ? $_GET['table'] : 'products';
$is_view = in_array($current_table, $views);

$action_result = '';

// ===== ДОБАВЛЕНИЕ =====
if (isset($_POST['add']) && !$is_view) {
    $columns = [];
    $values = [];
    foreach ($_POST as $key => $value) {
        if ($key !== 'add' && $key !== 'table_name') {
            $columns[] = "`$key`";
            $values[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
        }
    }
    if (!empty($columns)) {
        $query = "INSERT INTO $current_table (" . implode(',', $columns) . ") VALUES (" . implode(',', $values) . ")";
        if (mysqli_query($conn, $query)) {
            $action_result = '<div class="success">Запись добавлена</div>';
        } else {
            $action_result = '<div class="error">Ошибка: ' . mysqli_error($conn) . '</div>';
        }
    }
    header('Location: admin.php?admin=1&table=' . $current_table);
    exit();
}

// ===== УДАЛЕНИЕ =====
if (isset($_GET['delete']) && !$is_view) {
    $id = (int)$_GET['delete'];
    $query = "DELETE FROM $current_table WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        $action_result = '<div class="success">Запись удалена</div>';
    } else {
        $action_result = '<div class="error">Ошибка: ' . mysqli_error($conn) . '</div>';
    }
    header('Location: admin.php?admin=1&table=' . $current_table);
    exit();
}

// ===== РЕДАКТИРОВАНИЕ =====
if (isset($_POST['edit']) && !$is_view) {
    $id = (int)$_POST['id'];
    $set = [];
    foreach ($_POST as $key => $value) {
        if ($key !== 'edit' && $key !== 'id' && $key !== 'table_name') {
            $set[] = "`$key` = '" . mysqli_real_escape_string($conn, $value) . "'";
        }
    }
    if (!empty($set)) {
        $query = "UPDATE $current_table SET " . implode(',', $set) . " WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $action_result = '<div class="success">Запись обновлена</div>';
        } else {
            $action_result = '<div class="error">Ошибка: ' . mysqli_error($conn) . '</div>';
        }
    }
    header('Location: admin.php?admin=1&table=' . $current_table);
    exit();
}

$data = mysqli_query($conn, "SELECT * FROM $current_table");
$edit_row = null;
if (isset($_GET['edit_id']) && !$is_view) {
    $edit_id = (int)$_GET['edit_id'];
    $edit_result = mysqli_query($conn, "SELECT * FROM $current_table WHERE id = $edit_id");
    $edit_row = mysqli_fetch_assoc($edit_result);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenLeaf - Админ-панель</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-header {
            background-color: #37494A;
            color: white;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        .admin-header h1 {
            font-size: 24px;
        }
        .admin-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }
        .admin-menu a {
            padding: 8px 16px;
            background-color: #DDE6D8;
            border-radius: 8px;
            text-decoration: none;
            color: #37494A;
            transition: all 0.3s;
            font-size: 14px;
        }
        .admin-menu a:hover {
            background-color: #C9BFA6;
        }
        .admin-menu a.active {
            background-color: #C9BFA6;
            color: #37494A;
        }
        .admin-menu strong {
            color: #37494A;
            margin-right: 5px;
        }
        .admin-table {
            width: 100%;
            background-color: white;
            border-radius: 16px;
            overflow-x: auto;
            display: block;
        }
        .admin-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th,
        .admin-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #DDE6D8;
        }
        .admin-table th {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            background-color: #F6F8F4;
            color: #37494A;
        }
        .view-note {
            background-color: #C9BFA6;
            color: #37494A;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        .btn--small {
            padding: 5px 12px;
            font-size: 12px;
            margin-right: 5px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn--edit {
            background-color: #37494A;
            color: white;
        }
        .btn--edit:hover {
            background-color: #2A3A3B;
        }
        .btn--danger {
            background-color: #c0392b;
            color: white;
        }
        .btn--danger:hover {
            background-color: #a93226;
        }
        .btn--add {
            background-color: #C9BFA6;
            color: #37494A;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn--add:hover {
            background-color: #B8AE96;
        }
        .btn--save {
            background-color: #37494A;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn--save:hover {
            background-color: #2A3A3B;
        }
        .add-form {
            background-color: #F6F8F4;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
        }
        .add-form input,
        .add-form select,
        .add-form textarea {
            padding: 8px 12px;
            border: 1px solid #DDE6D8;
            border-radius: 8px;
            margin-right: 10px;
            margin-bottom: 10px;
            font-family: 'Cormorant', serif;
        }
        .add-form label {
            margin-right: 5px;
            font-weight: 500;
            color: #37494A;
        }
        .edit-form {
            background-color: #F6F8F4;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
        }
        .edit-form input,
        .edit-form select,
        .edit-form textarea {
            padding: 8px 12px;
            border: 1px solid #DDE6D8;
            border-radius: 8px;
            margin-right: 10px;
            margin-bottom: 10px;
            font-family: 'Cormorant', serif;
        }
        .edit-form label {
            margin-right: 5px;
            font-weight: 500;
            color: #37494A;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .cancel-link {
            color: #c0392b;
            text-decoration: none;
            margin-left: 10px;
        }
        .cancel-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="admin-header">
    <div class="container">
        <h1>Админ-панель GreenLeaf</h1>
        <p style="font-size:14px; color:#C9BFA6;">Таблицы: просмотр, добавление, редактирование, удаление</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="admin-menu">
            <strong>Таблицы:</strong>
            <?php foreach ($tables as $t): ?>
                <a href="admin.php?admin=1&table=<?= $t ?>" class="<?= $current_table == $t ? 'active' : '' ?>"><?= $t ?></a>
            <?php endforeach; ?>
            <strong style="margin-left:20px;">Представления:</strong>
            <?php foreach ($views as $v): ?>
                <a href="admin.php?admin=1&table=<?= $v ?>" class="<?= $current_table == $v ? 'active' : '' ?>"><?= $v ?></a>
            <?php endforeach; ?>
        </div>

        <?= $action_result ?>

        <?php if ($is_view): ?>
            <div class="view-note">Просмотр представления (только чтение)</div>
        <?php endif; ?>

        <?php if (!$is_view): ?>
        <div class="add-form">
            <h3>Добавить запись в «<?= $current_table ?>»</h3>
            <form method="POST" action="admin.php?admin=1&table=<?= $current_table ?>">
                <input type="hidden" name="table_name" value="<?= $current_table ?>">
                <?php
                $fields = mysqli_fetch_fields($data);
                foreach ($fields as $field):
                    if ($field->name === 'id' || $field->name === 'created_at') continue;
                    $field_name = $field->name;
                ?>
                    <label><?= $field_name ?>:</label>
                    <input type="text" name="<?= $field_name ?>" placeholder="<?= $field_name ?>">
                <?php endforeach; ?>
                <button type="submit" name="add" class="btn--add">Добавить</button>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($edit_row && !$is_view): ?>
        <div class="edit-form">
            <h3>Редактировать запись (ID: <?= $edit_row['id'] ?>)</h3>
            <form method="POST" action="admin.php?admin=1&table=<?= $current_table ?>">
                <input type="hidden" name="id" value="<?= $edit_row['id'] ?>">
                <input type="hidden" name="table_name" value="<?= $current_table ?>">
                <?php
                $fields = mysqli_fetch_fields($data);
                foreach ($fields as $field):
                    if ($field->name === 'id' || $field->name === 'created_at') continue;
                    $field_name = $field->name;
                    $value = htmlspecialchars($edit_row[$field_name] ?? '');
                ?>
                    <label><?= $field_name ?>:</label>
                    <input type="text" name="<?= $field_name ?>" value="<?= $value ?>">
                <?php endforeach; ?>
                <button type="submit" name="edit" class="btn--save">Сохранить</button>
                <a href="admin.php?admin=1&table=<?= $current_table ?>" class="cancel-link">Отмена</a>
            </form>
        </div>
        <?php endif; ?>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <?php if ($fields = mysqli_fetch_fields($data)): ?>
                            <?php foreach ($fields as $field): ?>
                                <th><?= $field->name ?></th>
                            <?php endforeach; ?>
                            <th>Действия</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($conn, "SELECT * FROM $current_table");
                    if (mysqli_num_rows($data) > 0):
                        while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <?php foreach ($row as $key => $value): ?>
                            <td><?= htmlspecialchars(substr($value, 0, 50)) ?></td>
                        <?php endforeach; ?>
                        <td>
                            <?php if (!$is_view && isset($row['id'])): ?>
                                <a href="admin.php?admin=1&table=<?= $current_table ?>&edit_id=<?= $row['id'] ?>" class="btn--small btn--edit">✏️</a>
                                <a href="admin.php?admin=1&table=<?= $current_table ?>&delete=<?= $row['id'] ?>" class="btn--small btn--danger" onclick="return confirm('Удалить запись?')">🗑️</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="100" style="text-align:center;padding:30px;">Нет данных</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<footer class="footer" style="margin-top:60px;">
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

</body>
</html>