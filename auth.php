<?php
session_start();
require 'koneksi.php';

$pesan = "";


if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {

        $pesan = "Nama dan password wajib diisi!";

    } elseif (strlen($password) < 6) {

        $pesan = "Password minimal 6 karakter!";

    } else {

        
        $stmt = $conn->prepare("SELECT id FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $pesan = "Nama sudah terdaftar!";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (nama, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama, $hashed_password);

            if ($stmt->execute()) {
                $pesan = "Registrasi berhasil!";
            } else {
                $pesan = "Terjadi kesalahan!";
            }
        }
    }
}


if (isset($_POST['login'])) {

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {

        $pesan = "Nama dan password wajib diisi!";

    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();

        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $stmt->bind_result($hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {

                $_SESSION['nama'] = $nama;

                header("Location: dashboard.php");
                exit();

            } else {

                $pesan = "Password salah!";
            }

        } else {

            $pesan = "User tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login & Register</title>
</head>
<body>

<?php
if ($pesan != "") {
    echo "<h3>$pesan</h3>";
}
?>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="register">Register</button>
</form>

<hr>

<h2>Login</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>

</body>
</html>