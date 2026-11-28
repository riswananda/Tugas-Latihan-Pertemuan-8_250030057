<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/users.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$user = new user();

$role = $_SESSION['role'];
$aksi = $_POST['aksi'] ?? '';

$halaman = 'beranda.php';

if ($role === 'admin') {
    $halaman = 'admin.php';
} elseif ($role === 'editor') {
    $halaman = 'editor.php';
}

try {

    if ($aksi === 'tambah' && $role === 'admin') {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleBaru = $_POST['role'] ?? 'viewer';

        if (
            $nama === '' ||
            $email === '' ||
            $password === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new Exception("Data pengguna tidak valid.");
        }

        if (!in_array($roleBaru, ['admin', 'editor', 'viewer'], true)) {
            throw new Exception("Role tidak valid.");
        }

        $user->createUser($nama, $email, $password, $roleBaru);

        $_SESSION['pesan'] = "Pengguna berhasil ditambahkan.";

    } elseif (
        $aksi === 'edit' &&
        in_array($role, ['admin', 'editor'], true)
    ) {

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (
            $id === false ||
            $id === null ||
            $id < 0 ||
            $nama === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new Exception("Data pengguna tidak valid.");
        }

        $data = $user->getUserById($id);

        if (!$data) {
            throw new Exception("Pengguna tidak ditemukan.");
        }

        if ($role === 'admin') {

            $password = $_POST['password'] ?? '';
            $roleBaru = $_POST['role'] ?? '';

            if (!in_array($roleBaru, ['admin', 'editor', 'viewer'], true)) {
                throw new Exception("Role tidak valid.");
            }

            $user->updateUser(
                $id,
                $nama,
                $email,
                $password,
                $roleBaru
            );

        } else {

            $user->updateUser($id, $nama, $email);
        }

        $_SESSION['pesan'] = "Data pengguna berhasil diperbarui.";

    } elseif ($aksi === 'hapus' && $role === 'admin') {

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id < 0) {
            throw new Exception("ID pengguna tidak valid.");
        }

        if ($id === (int)$_SESSION['user_id']) {
            throw new Exception("Anda tidak dapat menghapus akun sendiri.");
        }

        $data = $user->getUserById($id);

        if (!$data) {
            throw new Exception("Pengguna tidak ditemukan.");
        }

        $user->deleteUser($id);

        $_SESSION['pesan'] = "Pengguna berhasil dihapus.";

    } else {

        throw new Exception("Anda tidak memiliki izin melakukan tindakan ini.");
    }

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        $_SESSION['pesan'] = "Gagal: Email sudah digunakan pengguna lain.";
    } else {
        $_SESSION['pesan'] = "Gagal: Terjadi kesalahan pada database.";
    }

} catch (Throwable $e) {

    $_SESSION['pesan'] = "Gagal: " . $e->getMessage();
}

header("Location: " . $halaman);
exit;
?>