<?php
include '../config.php';
include '../auth.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $supplier_id = $_POST['supplier_id'];

    $sql = "UPDATE Product 
            SET name='$name', price='$price', supplier_id='$supplier_id' 
            WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: view_products.php");
}

$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM Product WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Edit Product</h1>
        <p>Update product information.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" value="<?php echo $product['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" value="<?php echo $product['price']; ?>" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="supplier_id">Supplier</label>
                    <select id="supplier_id" name="supplier_id">
                        <?php
                        $suppliers = mysqli_query($conn, "SELECT * FROM Supplier");
                        while ($row = mysqli_fetch_assoc($suppliers)) {
                            $selected = ($row['id'] == $product['supplier_id']) ? "selected" : "";
                            echo "<option value='".$row['id']."' $selected>".$row['name']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update" class="btn">Update</button>
                </div>
            </form>
        </div>
    </section>
</div>

</body>
</html>