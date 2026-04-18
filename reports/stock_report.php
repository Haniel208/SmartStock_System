<?php
include '../config.php';
include '../auth.php';

$sql = "SELECT  
            p.name, 
            IFNULL(SUM(se.quantity),0) AS total_stock_in, 
            IFNULL(SUM(s.quantity),0) AS total_sold, 
            (IFNULL(SUM(se.quantity),0) - IFNULL(SUM(s.quantity),0)) AS remaining_stock
        FROM Product p
        LEFT JOIN StockEntry se ON p.id = se.product_id
        LEFT JOIN Sale s ON p.id = s.product_id
        GROUP BY p.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Report</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Stock Report</h1>
        <p>Overview of stock levels and inventory status.</p>
    </header>

    <section class="content-section">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Total Stock In</th>
                        <th>Total Sold</th>
                        <th>Remaining</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['total_stock_in']; ?></td>
                    <td><?php echo $row['total_sold']; ?></td>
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