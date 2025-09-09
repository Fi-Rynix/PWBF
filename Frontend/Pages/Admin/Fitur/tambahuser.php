<?php
include '../../dbconnection.php';
require_once '../class/user.php';

$db = new Connection();
$conn = $db->getConnection();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $retype = $_POST['retype'];

    if ($password !== $retype) {
        $error = 'Password dan retype password tidak sama!';
    } else {
        $user = new User();
        $user->set_user(0, $nama, $email, $password);

        $query = "INSERT INTO user (nama, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sss', $user->get_user()['nama'], $user->get_user()['email'], $user->get_user()['password']);
        $stmt->execute();
        $stmt->close();

        header('Location: ../datauser.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; }
        .form-container {
            max-width: 350px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 24px 32px;
        }
        h2 { text-align: center; color: #1436a3; margin-bottom: 24px; }
        label { font-weight: bold; color: #1436a3; margin-bottom: 8px; display: block; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 8px; margin-bottom: 16px;
            border: 1px solid #ccc; border-radius: 4px; font-size: 15px;
        }
        button {
            width: 100%; padding: 10px; background: #1436a3; color: #fff;
            border: none; border-radius: 4px; font-size: 16px; cursor: pointer;
            margin-top: 8px; transition: background 0.2s;
        }
        button:hover { background: #0d2477; }
        .error { color: red; text-align: center; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Tambah User</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nama:</label>
            <input type="text" name="nama" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Retype Password:</label>
            <input type="password" name="retype" required>
            <button type="submit">Tambah</button>
        </form>
    </div>
</body>
</html>