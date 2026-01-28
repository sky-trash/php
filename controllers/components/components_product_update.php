<?php
$mysql = require_once "../connect.php";
$productId = $_POST["id"];
$title = $_POST["title"];
$desc = $_POST["desc"];
$prise = $_POST["prise"];

$sql = "UPDATE products SET title = '$title', description = '$desc', prise = '$prise' WHERE id = $productId";
$product = mysqli_query($mysql, $sql);

header ("Location: ../../../product.php?id=$productId");



