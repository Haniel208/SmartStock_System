<?php
include 'auth.php';
include 'config.php';

// Total products
$products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Product"))['total'];

// Total sales
$sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM Sale"))['total'];

// Total stock
$stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM StockEntry"))['total'];

// Low stock alert count
$low_stock_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM (
    SELECT p.id, (IFNULL(SUM(se.quantity),0) - IFNULL(SUM(s.quantity),0)) AS remaining_stock
    FROM Product p
    LEFT JOIN StockEntry se ON p.id = se.product_id
    LEFT JOIN Sale s ON p.id = s.product_id
    GROUP BY p.id
    HAVING remaining_stock <= 5
) AS low_stock"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartStock Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">
    <header class="dashboard-header">
        <h1>SmartStock Dashboard</h1>
        <p>Overview of products, stock, sales, and alerts for your inventory.</p>
    </header>

    <div class="stats-grid">
        <div class="card">
            <h3>Total Products</h3>
            <p><?php echo $products; ?></p>
            <strong>Active items in catalog</strong>
        </div>
        <div class="card">
            <h3>Total Stock Added</h3>
            <p><?php echo $stock; ?></p>
            <strong>Stock entries recorded</strong>
        </div>
        <div class="card">
            <h3>Total Sales</h3>
            <p><?php echo $sales; ?></p>
            <strong>Quantity sold so far</strong>
        </div>
        <div class="card card--alert">
            <h3>Low Stock Alerts</h3>
            <p><?php echo $low_stock_count; ?></p>
            <strong>Products with stock ≤ 5</strong>
        </div>
    </div>

    <div class="actions">
        <a href="products/view_product.php" class="btn">View Products</a>
        <a href="stock/view_stock.php" class="btn">View Stock</a>
        <a href="sales/view_sales.php" class="btn">View Sales</a>
        <a href="suppliers/view_suppliers.php" class="btn">View Suppliers</a>
    </div>

    <section class="reports-panel">
        <h2>Reports & Alerts</h2>
        <div class="report-links">
            <a href="reports/stock_report.php">Stock Report</a>
            <a href="reports/sales_report.php">Sales Report</a>
            <a href="reports/low_stock.php">Low Stock Alerts</a>
        </div>
    </section>

    <footer class="dashboard-footer">
        <a href="logout.php" class="btn secondary">Logout</a>
    </footer>
</div>

</body>
</html>