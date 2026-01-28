<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <table class="table table-bordered mt-5">
        <thead>
            <tr>
                <th>id</th>
                <th>логин</th>
                <th>пароль</th>
                <th>фамилия</th>
                <th>имя</th>
                <th>роль</th>
                <th>пол</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
        <?php
    $sql = "SELECT * FROM `users`";
    $tables = mysqli_query($mysql, $sql);
    while ($table = mysqli_fetch_assoc($tables)) {

        echo "
                <tr>
                    <th>$table[id]</th>
                    <td>$table[login]</td>
                    <td>$table[password]</td>
                    <td>$table[surname]</td>
                    <td>$table[name]</td>
                    <td>$table[role]</td>
                    <td>$table[sex]</td>
                    <td>$table[created_at]</td>
                    <td>
                        <a href=user_update.php?id=$table[id]><button type=button>Изменить</button></a>
                        <a href=controllers/components/user_delete.php?id=$table[id]><button type=button>Удалить</button></a>
                    </td>
                </tr>
                ";
            }
            ?>
        </tbody>
    </table>
</body>

</html>