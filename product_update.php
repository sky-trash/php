<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- Шапка -->
    <?php require_once "repetitive/header.php" ?>

    <?php
    $productId = $_GET["id"];
    $sql = "SELECT * FROM products WHERE id = $productId";
    $products = mysqli_query($mysql, $sql);
    $productData = mysqli_fetch_assoc($products);

    ?>
    <!-- Добавление товара -->
    <div class="container">
        <form action="controllers/components/product_update.php" method="post">
            <input type="hidden" name="id" value="<?= $productData["id"] ?>">
            <h2 class="mt-5">Добавить товар</h2>
            <div>
                <input name="title" type="text" value="<?= $productData["title"] ?>">
            </div>
            <textarea name="desc" style="height: 100px"><?= $productData["description"] ?></textarea>
            <div>
                <div>
                    <input name="prise" type="text" value="<?= $productData["prise"] ?>" aria-label="Цена">
                </div>
            </div>
            <input type="submit" name="reg" value="Изменить товар">
        </form>
        <form action="product.php">
            <button type="submit" name="reg">Назад</button>
        </form>
    </div>
</body>

</html>