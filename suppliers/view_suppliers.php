<?php
include '../config.php';
include '../auth.php';

$result = mysqli_query($conn, "SELECT * FROM Supplier");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Suppliers List</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Supplier Management</h1>
        <p>View and manage suppliers.</p>
    </header>

    <section class="content-section">
        <h2>Suppliers List</h2>
        <div class="action-links">
            <a href="add_suppliers.php" class="btn">Add New Supplier</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td>
                        <a href="edit_suppliers.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                        <a href="delete_suppliers.php?id=<?php echo $row['id']; ?>" class="btn secondary">Delete</a>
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