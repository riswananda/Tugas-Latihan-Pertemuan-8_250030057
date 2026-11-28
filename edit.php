<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/users.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if (!in_array($role, ['admin', 'editor'], true)) {
    http_response_code(403);
    exit("Akses ditolak. Anda tidak memiliki izin mengedit data.");
}

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null || $id < 0) {
    exit("ID pengguna tidak valid.");
}

$user = new user();
$data = $user->getUserById($id);

if (!$data) {
    exit("Data pengguna tidak ditemukan.");
}

$halaman = $role === 'admin' ? 'admin.php' : 'editor.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pengguna</title>
</head>
<body>

    <h2>Edit Data Pengguna</h2>

    <form action="proses_crud.php" method="POST">

        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id" value="<?php echo (int)$data['id']; ?>">

        <label for="nama">Nama:</label><br>
        <input
            type="text"
            id="nama"
            name="nama"
            value="<?php echo htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>

        <label for="email">Email:</label><br>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>

        <?php if ($role === 'admin') { ?>

            <label for="password">Password Baru (kosongkan jika tidak diubah):</label><br>
            <input type="password" id="password" name="password">

            <br><br>

            <label for="role">Role:</label><br>
            <select id="role" name="role" required>
                <option value="admin" <?php echo $data['role'] === 'admin' ? 'selected' : ''; ?>>
                    Admin
                </option>

                <option value="editor" <?php echo $data['role'] === 'editor' ? 'selected' : ''; ?>>
                    Editor
                </option>

                <option value="viewer" <?php echo $data['role'] === 'viewer' ? 'selected' : ''; ?>>
                    Viewer
                </option>
            </select>

            <br><br>

        <?php } ?>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>

    <a href="<?php echo $halaman; ?>">Kembali ke Daftar Pengguna</a>

</body>
</html>