<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$count = array_sum($_SESSION['cart']);
echo $count;
?>