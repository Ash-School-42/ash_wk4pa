<?php
    require_once('../model/productinfo_controller.php');
    $product_arr = get_products();
?>
<style>
    table {
        border-spacing: 5px;
    }
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    th, td {
        padding: 15px;
        text-align: center;
    }
    th {
        background-color: lightskyblue;
    }
    tr:nth-child(odd) {
        background-color:lightgrey;
    }
</style>
<html>
    <head>
        <title>Week4 PA - jamash0376</title>
    </head>

    <body>
        <h2>Current Products:</h2>
        <table>
            <tr style="font-size:large;">
                <th>Product #</th>
                <th>Name</th>
                <th>Type</th>
            </tr>

            <?php foreach($product_arr as $product):?>
                <tr>
                    <td><?php echo $product["ProductNo"];?></td>
                    <td><?php echo $product["Name"];?></td>
                    <td><?php echo $product["Type"];?></td>
                </tr>
            <?php endforeach;?>
        </table>
    </body>

</html>