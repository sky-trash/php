<?php
$mysql = require_once "../connect.php";

$userId = $_GET["id"];
$sql = "DELETE FROM users WHERE id = $userId";
$user = mysqli_query($mysql, $sql);

header ("Location: ../../../index.php?id=$userId");