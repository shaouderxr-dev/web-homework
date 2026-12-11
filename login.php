<?php
// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// TD4 - Exercise 4: login form
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Login</h1>

    <?php if (isset($_GET["error"])): ?>
        <p class="error">Incorrect username or password.</p>
    <?php endif; ?>

    <form action="check_login.php" method="POST">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
