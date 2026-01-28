<?php
$mysql = require_once "../connect.php";
error_reporting(0);
$userId = $_POST["id"];
$login = $_POST["login"];
$psw = $_POST["psw"];
$repsw = $_POST["repsw"];
$surname = $_POST["surname"];
$name = $_POST["name"];
$sex = $_POST["sex"];
$reg = $_POST["reg"];

$sql = "UPDATE `users` SET login='$login', password='$psw', surname='$surname', name='$name', sex='$sex' WHERE id = $userId";

if ($reg) {
    if ($login && $psw && $repsw && $surname && $name && $sex) {
        if ($psw == $repsw) {
            $users = mysqli_query($mysql, $sql);


            if ($users) {
                echo $$_SESSION['right'] = "Вы успешно зарегистрировались и добавили товары";
            } else {
                echo $_SESSION['not_true'] = "Произошла ошибка обратитесьв поддержку";
            }
        } else {
            echo $_SESSION['not_true'] = "Пароль должны совпадать";
        }
    } else {
        echo $_SESSION['not_true'] = 'Запоните все поля';
    }
}
header("Location: /?id=$userId");