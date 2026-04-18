<?php
include '../config.php';
include '../auth.php';

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $date = $_POST['date'];

    $sql = "INSERT INTO Sale (product_id, quantity, date)
            VALUES ('$product_id', '$quantity', '$date')";

    mysqli_query($conn, $sql);
    header("Location: view_sales.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Sale</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Add Sale</h1>
        <p>Record a new sale transaction.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="product_id">Product</label>
                    <select id="product_id" name="product_id" required>
                        <option value="">Select Product</option>
                        <?php
                        $products = mysqli_query($conn, "SELECT * FROM Product");
                        while ($row = mysqli_fetch_assoc($products)) {
                            echo "<option value='".$row['id']."'>".$row['name']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity Sold</label>
                    <input type="number" id="quantity" name="quantity" placeholder="Quantity Sold" required>
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="submit" class="btn">Record Sale</button>
                </div>
            </form>
        </div>
    </section>
</div>

</body>
</html>