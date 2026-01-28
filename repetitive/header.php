<?php
$mysql = require_once "controllers/connect.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <header>
            <nav class="navbar navbar-expand-lg bg-success">
                <div class="container-fluid">
                    <a class="navbar-brand" href="/">
                        <h3>LOGO</h3>
                    </a>
                    <div>
                        <ul class="navbar-nav">
                            <li>
                                <a href="/" class="nav-link active" aria-current="page">Пользователь</a>
                            </li>
                            <li>
                                <a href="product.php" class="nav-link active">Продукт</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
    </div>
</body>

</html>