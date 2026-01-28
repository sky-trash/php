<?php
$mysql = require_once "../connect.php";
$login = $_POST["login"];
$psw = $_POST["psw"];
$repsw = $_POST["repsw"];
$surname = $_POST["surname"];
$name = $_POST["name"];
$sex = $_POST["sex"];
$reg = $_POST["reg"];

$sql = "INSERT INTO `users` (`login`, `password`, `surname`, `name`, `sex`) 
        VALUES ('$login', '$psw', '$surname', '$name', '$sex')";

$userSql = "SELECT 'id' FROM users WHERE login = '$login'";
$userLogin = mysqli_query($mysql, $userSql);
$userRows = mysqli_num_rows($userLogin);

if ($reg) {
    if ($login && $psw && $repsw && $surname && $name && $sex) {
        if ($psw == $repsw) {
            if ($userRows == 0) {
                $users = mysqli_query($mysql, $sql);


                if ($users) {
                    $_SESSION['right'] = "Вы успешно зарегистрировались и добавили товары";
                } else {
                    $_SESSION['not_true'] = "Произошла ошибка обратитесьв поддержку";
                }
            } else {
                $_SESSION['not_true'] = "Такой логин уже существует!";
            }
        } else {
            $_SESSION['not_true'] = "Пароль должны совпадать";
        }
    } else {
        $_SESSION['not_true'] = 'Запоните все поля';
    }
}

header("Location: ../../index.php");
