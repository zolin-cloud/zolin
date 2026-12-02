<?php
include 'db.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart/cart.php");
    exit;
}

include 'template/header.php';
?>

<section class="main" style="padding: 50px 0; min-height: 60vh;">
    <div class="container">
        <div class="dishes-header">
            <h2 class="section-title">Оформление заказа</h2>
            <p class="section-subtitle">Заполните данные для доставки</p>
        </div>

        <form method="POST" action="process_order.php" style="max-width: 500px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 5px 25px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 15px; font-size: 20px;">Данные для доставки:</h3>
            <input type="text" name="address" placeholder="Адрес доставки" required style="width: 100%; padding: 15px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 15px;">
            <input type="text" name="phone" placeholder="Номер телефона" required style="width: 100%; padding: 15px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 25px;">

            <h3 style="margin-bottom: 15px; font-size: 20px;">Способ оплаты:</h3>
            <select name="payment_method" required style="width: 100%; padding: 15px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 30px;">
                <option value="cash">Наличными при получении</option>
                <option value="card">Банковской картой</option>
            </select>

            <button type="submit" class="main-button" style="width: 100%;">Подтвердить заказ</button>
        </form>
    </div>
</section>

<?php include 'template/footer.php'; ?>