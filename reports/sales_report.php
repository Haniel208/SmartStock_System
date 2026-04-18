<?php
include '../config.php';
include '../auth.php';

$result = null;

if (isset($_POST['filter'])) {
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $sql = "SELECT Product.name, 
                   SUM(Sale.quantity) AS total_quantity, 
                   SUM(Sale.quantity * Product.price) AS total_revenue
            FROM Sale
            JOIN Product ON Sale.product_id = Product.id
            WHERE Sale.date BETWEEN '$start' AND '$end'
            GROUP BY Product.id";
} else {
    $sql = "SELECT Product.name, 
                   SUM(Sale.quantity) AS total_quantity, 
                   SUM(Sale.quantity * Product.price) AS total_revenue
            FROM Sale
            JOIN Product ON Sale.product_id = Product.id
            GROUP BY Product.id";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Sales Report</h1>
        <p>View sales data and revenue by product.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date">
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date">
                </div>
                <div class="form-actions">
                    <button type="submit" name="filter" class="btn">Filter</button>
                </div>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Total Quantity Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['total_quantity']; ?></td>
                    <td><?php echo $row['total_revenue']; ?></td>
                </tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </section>
</div>

</body>
</html>