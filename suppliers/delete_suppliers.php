<?php
include '../config.php';
include '../auth.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM Supplier WHERE id=$id");

header("Location: view_suppliers.php");
?>