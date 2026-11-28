<?php
require_once __DIR__ . '/session.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

if (!in_array($_SESSION['role'], ['admin', 'editor'], true)) {
    http_response_code(403);
    exit("Anda tidak memiliki akses ke halaman ini.");
}

require_once __DIR__ . '/users.php';

$user = new user();
$dataUsers = $user->getAllUsers();

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Editor</title>

    <style>
        .daftar-pengguna {
            display: grid;
            grid-template-columns: 50px 150px 250px 100px 100px;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
        }

        .judul {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Halaman Editor</h2>

    <?php if ($pesan !== '') { ?>
        <p><?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <h3>Data Pengguna</h3>

    <div class="daftar-pengguna judul">
        <span>ID</span>
        <span>Nama</span>
        <span>Email</span>
        <span>Role</span>
        <span>Aksi</span>
    </div>

    <?php foreach ($dataUsers as $row) { ?>

        <div class="daftar-pengguna">

            <span><?php echo (int)$row['id']; ?></span>

            <span><?php echo htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8'); ?></span>

            <span><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></span>

            <span><?php echo htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8'); ?></span>

            <span>
                <a href="edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
            </span>

        </div>

    <?php } ?>

    <br>

    <p>Selamat datang di halaman Editor.</p>

    <a href="dashboard.php">Kembali ke Dashboard</a>

    <br><br>

    <a href="counter.php">Lihat Jumlah Login</a>

    <br><br>

    <a href="dashboard.php?logout=true">Logout</a>

</body>
</html>