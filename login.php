<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

    <h2>Login</h2>

    <?php
    if (isset($_GET['timeout']) && $_GET['timeout'] == '1') {
        echo "<p style='color: black;'>Sesi telah berakhir. Silakan login kembali.</p>";
    }
    ?>

    <form action="login_proses.php" method="POST">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <input type="submit" value="Login">

    </form>

</body>
</html>