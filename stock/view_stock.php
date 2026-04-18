<?php
include '../config.php';
include '../auth.php';

$sql = "SELECT StockEntry.*, Product.name AS product_name
        FROM StockEntry
        JOIN Product ON StockEntry.product_id = Product.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Entries</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Stock Management</h1>
        <p>View all stock entries.</p>
    </header>

    <section class="content-section">
        <h2>Stock Entries</h2>
        <div class="action-links">
            <a href="add_stock.php" class="btn">Add Stock</a>
            <a href="filter_stock.php" class="btn">Filter Stock</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                </tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </section>
</div>

</body>
</html>