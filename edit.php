<?php
session_start();
require 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_baru = trim($_POST['nama']);
    $password_baru = trim($_POST['password']);

    if (!empty($password_baru)) {
        $hashed_password = password_hash($password_baru, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama_baru, $hashed_password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama_baru, $id);
    }

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal memperbarui data: " . $stmt->error;
    }
}

$stmt = $conn->prepare("SELECT nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pengguna</title>
    <style>
        .container {
            border: 2px solid #2c4a6b;
            padding: 20px;
            margin: 20px;
            min-height: 400px;
        }
    </style>
</head>
<body>
    <div class>
        <h2>Edit Data Pengguna</h2>
        
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST" action="">
            Nama Pengguna:<br>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required><br><br>

            Password Baru:<br>
            <input type="password" name="password" placeholder="Masukkan password baru"><br><br>

            <button type="submit">Simpan Perubahan</button><br><br>
            <a href="dashboard.php"><button type="button">Batal</button></a>
        </form>
    </div>
</body>
</html>