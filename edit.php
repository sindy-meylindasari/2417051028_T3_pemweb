<?php
session_start();
require 'koneksi.php';

// Cek login admin
if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Cek id
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}

$user = $result->fetch_assoc();

// UPDATE DATA
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    // hash password baru
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "UPDATE users SET nama = ?, password = ? WHERE id = ?"
    );

    $stmt->bind_param(
        "ssi",
        $nama,
        $hashed_password,
        $id
    );

    if ($stmt->execute()) {

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Gagal update data!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pengguna</title>
</head>
<body>

<h1>Edit Data Pengguna</h1>

<form method="POST">

    <label>Nama Pengguna:</label>
    <br>

    <input
        type="text"
        name="nama"
        value="<?= htmlspecialchars($user['nama']); ?>"
        required
    >

    <br><br>

    <label>Password Baru:</label>
    <br>

    <input
        type="password"
        name="password"
        placeholder="Masukkan password baru"
        required
    >

    <br><br>

    <button type="submit" name="update">
        Simpan Perubahan
    </button>

</form>

<br>

<a href="dashboard.php">
    <button>Batal</button>
</a>

</body>
</html>