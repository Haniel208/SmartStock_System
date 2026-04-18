<?php
include '../config.php';
include '../auth.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $contact = $_POST['contact'];

    $sql = "UPDATE Supplier 
            SET name='$name', contact='$contact' 
            WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: view_suppliers.php");
}

$supplier = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM Supplier WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Supplier</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Edit Supplier</h1>
        <p>Update supplier information.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="name">Supplier Name</label>
                    <input type="text" id="name" name="name" value="<?php echo $supplier['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" id="contact" name="contact" value="<?php echo $supplier['contact']; ?>" required>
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