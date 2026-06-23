<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $rating = (int)$_POST['rating'];
    $text = mysqli_real_escape_string($conn, $_POST['text']);
    
    $query = "INSERT INTO reviews (user_id, product_id, rating, text, is_approved) VALUES ($user_id, $product_id, $rating, '$text', 0)";
    mysqli_query($conn, $query);
    
    header('Location: reviews.php?success=1');
    exit();
}
?>