<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    
    $username = "Гость";
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];

    // Считаем сумму
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $result = mysqli_query($con, "SELECT price FROM products WHERE id = $product_id");
        $row = mysqli_fetch_assoc($result);
        if ($row) $total_amount += $row['price'] * $qty;
    }

    // Сохраняем заказ в orders
    $sql_order = "INSERT INTO orders (username, total_amount, address, phone, payment_method, status) 
                  VALUES ('$username', '$total_amount', '$address', '$phone', '$payment_method', 'новый')";
    
    if (mysqli_query($con, $sql_order)) {
        $order_id = mysqli_insert_id($con);

        // Сохраняем товары в order_items
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $result = mysqli_query($con, "SELECT price FROM products WHERE id = $product_id");
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                $price = $row['price'];
                mysqli_query($con, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$product_id', '$qty', '$price')");
            }
        }

        unset($_SESSION['cart']); // Очищаем корзину

        include 'template/header.php';
        ?>
        <section class="main" style="padding: 80px 0; min-height: 60vh;">
            <div class="container" style="text-align: center;">
                <div style="background: #fff; padding: 50px; border-radius: 16px; box-shadow: 0 5px 25px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto;">
                    <h2 class="section-title" style="color: #6dc52b;">Заказ успешно оформлен!</h2>
                    <p style="font-size: 18px; color: #555; margin: 20px 0;">Мы свяжемся с вами в ближайшее время.</p>
                    <div style="background: #f9fafb; padding: 20px; border-radius: 12px; margin-bottom: 30px;">
                        <p>Номер заказа: <strong><?= $order_id ?></strong></p>
                    </div>
                    <a href="index.php" class="main-button">Вернуться на главную</a>
                </div>
            </div>
        </section>
        <?php
        include 'template/footer.php';
    } else {
        echo "Ошибка: " . mysqli_error($con);
    }
} else {
    header("Location: index.php");
    exit;
}
?>