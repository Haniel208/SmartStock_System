<?php
include '../config.php';
include '../auth.php';

$result = null;

if (isset($_POST['filter'])) {
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $sql = "SELECT StockEntry.*, Product.name AS product_name
            FROM StockEntry
            JOIN Product ON StockEntry.product_id = Product.id
            WHERE date BETWEEN '$start' AND '$end'";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Filter Stock</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Filter Stock</h1>
        <p>Filter stock entries by date range.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" required>
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="filter" class="btn">Filter</button>
                </div>
            </form>
        </div>

<?php if ($result) { ?>
        <h2>Filtered Results</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                </tr>
<?php } ?>

                </tbody>
            </table>
        </div>
<?php } ?>
    </section>
</div>

</body>
</html>