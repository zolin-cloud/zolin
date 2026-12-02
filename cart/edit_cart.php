<?php
include '../db.php';

if (isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['add_to_cart'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header('Location: cart.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'plus') $_SESSION['cart'][$id]++;
    if ($_GET['action'] == 'minus') {
        $_SESSION['cart'][$id]--;
        if ($_SESSION['cart'][$id] <= 0) unset($_SESSION['cart'][$id]);
    }
    if ($_GET['action'] == 'del') unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];

include '../template/header.php';
?>