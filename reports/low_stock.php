<?php
include '../config.php';
include '../auth.php';

$sql = "SELECT  
            p.name, 
            (IFNULL(SUM(se.quantity),0) - IFNULL(SUM(s.quantity),0)) AS remaining_stock
        FROM Product p
        LEFT JOIN StockEntry se ON p.id = se.product_id
        LEFT JOIN Sale s ON p.id = s.product_id
        GROUP BY p.id
        HAVING remaining_stock <= 5";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Alerts</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Low Stock Alerts</h1>
        <p>Products with stock levels at or below 5 units.</p>
    </header>

    <section class="content-section">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Remaining Stock</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['remaining_stock']; ?></td>
                </tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </section>
</div>

</body>
</html>