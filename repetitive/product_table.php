<table class="table table-bordered mt-5">
    <thead>
        <tr>
            <th>id</th>
            <th>Название</th>
            <th>Описание</th>
            <th>Цена</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM `products`";
        $productsTable = mysqli_query($mysql, $sql);
        while ($product = mysqli_fetch_assoc($productsTable)) {
            echo "
            <tr>
                <th>$product[id]</th>
                <td>$product[title]</td>
                <td>$product[description]</td>
                <td>$product[prise]</td>
                <td>
                    <a href=product_update.php?id=$product[id]><button type=button>Изменить</button></a>
                    <a href=controllers/components/product_delete.php?id=$product[id]><button type=button>Удалить</button></a>
                </td>
            </tr>
            ";
        }
        ?>
    </tbody>
</table>