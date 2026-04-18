<?php
include '../config.php';
include '../auth.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT Product.*, Supplier.name AS supplier_name 
        FROM Product 
        LEFT JOIN Supplier ON Product.supplier_id = Supplier.id";

if (!empty($search)) {
    $sql .= " WHERE Product.name LIKE '%$search%'";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Product Management</h1>
        <p>View and manage your product catalog.</p>
    </header>

    <section class="content-section">
        <h2>Product List</h2>
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search product...">
            <button type="submit">Search</button>
        </form>
        <div class="action-links">
            <a href="add_product.php" class="btn">Add New Product</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Supplier</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['supplier_name']; ?></td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                        <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn secondary">Delete</a>
                    </td>
                </tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </section>
</div>

</body>
</html>