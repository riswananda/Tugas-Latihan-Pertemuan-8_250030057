<?php
require_once __DIR__ . '/session.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit("Akses ditolak. Hanya Admin yang dapat menambahkan pengguna.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna</title>
</head>
<body>

    <h2>Tambah Pengguna</h2>

    <form action="proses_crud.php" method="POST">

        <input type="hidden" name="aksi" value="tambah">

        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" required>

        <br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required>

        <br><br>

        <label for="role">Role:</label><br>
        <select id="role" name="role" required>
            <option value="viewer">Viewer</option>
            <option value="editor">Editor</option>
            <option value="admin">Admin</option>
        </select>

        <br><br>

        <button type="submit">Tambah Pengguna</button>

    </form>

    <br>

    <a href="admin.php">Kembali ke Halaman Admin</a>

</body>
</html>