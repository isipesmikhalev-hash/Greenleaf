<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo 'not_logged_in';
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    
    $check = mysqli_query($conn, "SELECT id FROM favorites WHERE user_id = $user_id AND product_id = $product_id");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO favorites (user_id, product_id) VALUES ($user_id, $product_id)");
    }
    echo 'added';
} elseif (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM favorites WHERE user_id = $user_id AND product_id = $product_id");
    echo 'removed';
}
?>