<?php
include '../config.php';
include '../auth.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO Supplier (name, contact)
            VALUES ('$name', '$contact')";

    mysqli_query($conn, $sql);
    header("Location: view_suppliers.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Supplier</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>Add Supplier</h1>
        <p>Add a new supplier to the system.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="name">Supplier Name</label>
                    <input type="text" id="name" name="name" placeholder="Supplier Name" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" id="contact" name="contact" placeholder="Contact" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="submit" class="btn">Add Supplier</button>
                </div>
            </form>
        </div>
    </section>
</div>

</body>
</html>