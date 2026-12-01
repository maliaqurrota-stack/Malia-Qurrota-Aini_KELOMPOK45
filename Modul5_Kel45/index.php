<?php
require_once 'User.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul 5 - Login</title>
</head>
<body>
    <h1>Login - Kelompok 45</h1>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $auth = new AuthService($_POST['username'], $_POST['password']);
        $auth->login();
    }
    ?>

    <form action="./index.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>
