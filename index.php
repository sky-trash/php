<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- Шапка -->

    <?php
    require_once "repetitive/header.php"
    ?>

    <div class="container mt-5">
        <!-- Форма регистрации -->
        <form action="controllers/components/reg.php" method="post">
            <div>
                <div class="col-auto">
                    <input type="text" name="login" placeholder="Логин"><br>
                    <input type="password" name="psw" placeholder="Пароль"><br>
                    <input type="password" name="repsw" placeholder="Повторите пароль"><br>
                    <input type="text" name="surname" placeholder="Фамилия"><br>
                    <input type="text" name="name" placeholder="Имя"><br>
                    Пол:<br>
                    <input type="radio" name="sex" value="m" checked>Мужчина<br>
                    <input type="radio" name="sex" value="f">Женщина<br>
                </div>
            </div>
            <input type="submit" name="reg">
        </form>

        <?php
        error_reporting(0);
        echo $_SESSION['right'];
        echo $_SESSION['not_true'];
        unset($_SESSION['right']);
        unset($_SESSION['not_true']);
        ?>
        <form action="product.php">
            <button type="submit" name="reg">Перейти к продуктам</button>
        </form>

        <!-- Таблица -->
        <?php require_once "registration_table.php" ?>

    </div>


</body>

</html>