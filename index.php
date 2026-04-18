<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartStock Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="page-container">
    <header class="page-header">
        <h1>SmartStock System</h1>
        <p>Please log in to access the inventory management system.</p>
    </header>

    <section class="content-section">
        <div class="form-container">
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter Username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter Password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn">Login</button>
                </div>
            </form>
        </div>
    </section>
</div>

</body>
</html>