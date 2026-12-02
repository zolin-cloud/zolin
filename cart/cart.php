<?php
include 'edit_cart.php'; 
?>

<section class="main" style="padding: 50px 0; min-height: 60vh;">
    <div class="container">
        <h2 class="section-title" style="text-align: center; margin-bottom: 30px;">Ваша корзина</h2>

        <?php if (empty($cart)): ?>
            <p style="text-align: center;">Корзина пуста. <a href="../catalog/catalog.php" style="color: #6dc52b;">В каталог</a></p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 30px;">
                <tr style="background: #f9fafb;">
                    <th style="padding: 15px; text-align: left;">Товар</th>
                    <th style="padding: 15px;">Цена</th>
                    <th style="padding: 15px;">Кол-во</th>
                    <th style="padding: 15px;">Сумма</th>
                    <th style="padding: 15px;">Удалить</th>
                </tr>
                <?php 
                $total = 0;
                foreach ($cart as $id => $qty): 
                    $res = mysqli_query($con, "SELECT * FROM products WHERE id = $id");
                    if ($p = mysqli_fetch_assoc($res)):
                        $sum = $p['price'] * $qty;
                        $total += $sum;
                ?>
                    <tr>
                        <td style="padding: 15px; display: flex; align-items: center; gap: 10px;">
                            <img src="../image/<?= $p['image'] ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px;">
                            <?= $p['name'] ?>
                        </td>
                        <td style="padding: 15px; text-align: center;"><?= $p['price'] ?> ₽</td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="cart.php?action=minus&id=<?= $id ?>" style="color: #6dc52b; text-decoration: none; font-weight: bold;">-</a>
                            <?= $qty ?>
                            <a href="cart.php?action=plus&id=<?= $id ?>" style="color: #6dc52b; text-decoration: none; font-weight: bold;">+</a>
                        </td>
                        <td style="padding: 15px; text-align: center; font-weight: bold;"><?= $sum ?> ₽</td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="cart.php?action=del&id=<?= $id ?>" style="color: red; text-decoration: none;">✕</a>
                        </td>
                    </tr>
                <?php endif; endforeach; ?>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Итого: <span style="color: #6dc52b;"><?= $total ?> ₽</span></h3>
                <a href="../checkout.php" class="main-button" style="text-decoration: none; display: inline-block;">Оформить заказ</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../template/footer.php'; ?>