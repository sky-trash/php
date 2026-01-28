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

    <!-- Добавление товара -->
    <div class="container">
        <form action="controllers/components/product.php" method="post">
            <h2 class="mt-5">Добавить товар</h2>
            <div>
                <label>Название товара</label><br>
                <input name="title" type="text" placeholder="title">
            </div>
            <textarea name="desc" placeholder="Описание" style="height: 100px"></textarea>
            <div>
                <div>
                    <input name="prise" type="text" placeholder="Цена" aria-label="Цена">
                </div>
            </div>
            <input type="submit" name="reg" value="Добавить товар">
        </form>
        <form action="index.php">
            <button type="submit" name="reg">Перейти к регистрации</button>
        </form>
        <?php
        error_reporting(0);
        echo $_SESSION['right'];
        echo $_SESSION['not_true'];
        unset($_SESSION['right']);
        unset($_SESSION['not_true']);
        ?>
        <!-- Таблица -->
        <?php require_once "product_table.php" ?>


    </div>
</body>

</html>