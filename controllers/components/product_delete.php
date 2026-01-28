<?php
$mysql = require_once "../connect.php";

$userId = $_GET["id"];
$sql = "DELETE FROM products WHERE id = $userId";
$product = mysqli_query($mysql, $sql);

header ("Location: ../../../product.php?id=$userId");


