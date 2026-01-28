<?php
$mysql = require_once "../connect.php";
error_reporting(0);
$title = $_POST["title"];
$desc = $_POST["desc"];
$prise = $_POST["prise"];
$reg = $_POST["reg"];

$sql = "INSERT INTO `products`(`title`, `description`, `prise`) 
            VALUES ('$title','$desc','$prise')";

if ($reg) {
    if ($title && $desc && $prise) {
        $products = mysqli_query($connect, $sql);
        if ($products) {
            $_SESSION['right'] = "Вы успешно добавили товары";
        } else {
            $_SESSION['not_true'] = "Произошла ошибка обратитесь в поддержку";
        }
    } else {
        $_SESSION['not_true'] = "Запоните все поля";
    }
}
header("Location: ../../product.php");
