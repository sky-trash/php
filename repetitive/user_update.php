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
    <?php
    $userId = $_GET["id"];
    $sql = "SELECT * FROM users WHERE id = $userId";
    $users = mysqli_query($mysql, $sql);
    $userData = mysqli_fetch_assoc($users);

    ?>
    <div class="container mt-5">
        <!-- Форма изменения -->
        <form action="controllers/components/user_update.php" method="post">
            <div class="row g-3 align-items-center">
                <div class="col-auto">
                    <input type="hidden" name="id" value="<?= $userData["id"] ?>">
                    <input type="text" name="login" placeholder="Логин" value="<?= $userData["login"] ?>"><br>
                    <input type="password" name="psw" placeholder="Пароль" value="<?= $userData["password"] ?>"><br>
                    <input type="password" name="repsw" placeholder="Повторите пароль" value="<?= $userData["password"] ?>"><br>
                    <input type="text" name="surname" placeholder="Фамилия" value="<?= $userData["surname"] ?>"><br>
                    <input type="text" name="name" placeholder="Имя" value="<?= $userData["name"] ?>"><br>
                    Пол:<br>
                    <input type="radio" name="sex" checked value="m">Мужчина<br>
                    <input type="radio" name="sex" value="f">Женщина<br>
                </div>
            </div>
            <input type="submit" name="reg" value="Изменить">
        </form>
        <form action="/">
            <button type="submit" name="reg">Назад</button>
        </form>
</body>

</html>