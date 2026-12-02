<?php
include '../db.php';

$cat_id = (int)($_GET['category'] ?? 0);
$sort = $_GET['sort'] ?? '';

$sql = "SELECT * FROM products";
if ($cat_id > 0) $sql .= " WHERE category_id = $cat_id";
if ($sort == 'price_asc') $sql .= " ORDER BY price ASC";
if ($sort == 'price_desc') $sql .= " ORDER BY price DESC";

$result = mysqli_query($con, $sql);
$cat_result = mysqli_query($con, "SELECT * FROM categories");

include '../template/header.php';
?>

<section class="dishes" style="padding-top: 60px; min-height: 70vh;">
    <div class="container">
        <div class="dishes-header">
            <h2 class="section-title">Каталог</h2>
            <p class="section-subtitle">Made with premium & 100% Organic ingredients</p>
        </div>

        <form method="GET" style="margin-bottom: 40px; text-align: center;">
            <select name="category" style="padding: 12px 20px; border-radius: 30px; border: 1px solid #ccc; margin-right: 10px;">
                <option value="0">Все категории</option>
                <?php while ($c = mysqli_fetch_assoc($cat_result)): ?>
                    <option value="<?= $c['id'] ?>" <?= ($cat_id == $c['id']) ? 'selected' : '' ?>><?= $c['name'] ?></option>
                <?php endwhile; ?>
            </select>
            <select name="sort" style="padding: 12px 20px; border-radius: 30px; border: 1px solid #ccc; margin-right: 10px;">
                <option value="">По умолчанию</option>
                <option value="price_asc" <?= ($sort == 'price_asc') ? 'selected' : '' ?>>Цена вверх</option>
                <option value="price_desc" <?= ($sort == 'price_desc') ? 'selected' : '' ?>>Цена вниз</option>
            </select>
            <button type="submit" class="main-button" style="padding: 12px 35px;">Применить</button>
        </form>

        <div class="dishes-grid">
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
                <div class="dish-item">
                    <img src="../image/<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                    <h3><?= $p['name'] ?></h3>
                    <p><?= $p['description'] ?></p>
                    <p style="font-weight: bold; font-size: 20px; color: #6dc52b; margin: 15px 0;">
                        <?= $p['price'] ?> ₽
                    </p>
                    <form action="../cart/cart.php" method="POST">
                        <input type="hidden" name="add_to_cart" value="<?= $p['id'] ?>">
                        <button type="submit" class="main-button" style="padding: 10px 30px;">Купить</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include '../template/footer.php'; ?>