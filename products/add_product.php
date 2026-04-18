<?php
include '../config.php';
include '../auth.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $supplier_id = $_POST['supplier_id'];

    $sql = "INSERT INTO Product (name, price, supplier_id)
            VALUES ('$name', '$price', '$supplier_id')";

    mysqli_query($conn, $sql);
    header("Location: view_products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Add Product</h1>
        <p>Add a new product to your catalog.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" placeholder="Product Name" required>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" placeholder="Price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="supplier_id">Supplier</label>
                    <select id="supplier_id" name="supplier_id" required>
                        <option value="">Select Supplier</option>
                        <?php
                        $suppliers = mysqli_query($conn, "SELECT * FROM Supplier");
                        while ($row = mysqli_fetch_assoc($suppliers)) {
                            echo "<option value='".$row['id']."'>".$row['name']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="submit" class="btn">Add Product</button>
                </div>
            </form>
        </div>
    </section>
</div>

</body>
</html>