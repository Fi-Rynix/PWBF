<?php
session_start();
require_once '../dbconnection.php';
require_once '../belakang/class/user.php';

$db = new Connection();
$conn = $db->getConnection();

error_reporting(E_ALL);
ini_set('display_errors', 1);
$error = '';

if (!$conn) {
    die('<div class="alert alert-danger">Koneksi database gagal!</div>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT u.iduser, u.nama, u.email, u.password, ru.idrole, r.nama_role, ru.status
              FROM user u
              LEFT JOIN role_user ru ON ru.iduser = u.iduser
              LEFT JOIN role r ON r.idrole = ru.idrole
              WHERE u.email = ? AND ru.status = 1
              LIMIT 1";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $user = new User();
            $user->set_user($row['iduser'], $row['nama'], $row['email'], $row['password']);
            
            if ($row['idrole'] && $row['nama_role']) {
                require_once '../belakang/class/role.php';
                $role = new Role();
                $role->set_role($row['idrole'], $row['nama_role'], true);
                $user->set_role($role);
            }
            if (password_verify($password, $user->get_user()['password'])) {
                $_SESSION['logged_in'] = true;
                $_SESSION['user'] = [
                    'id'    => $user->get_user()['iduser'],
                    'nama'  => $user->get_user()['nama'],
                    'email' => $user->get_user()['email'],
                    'role'  => $row['idrole'],
                    'namarole' => $row['nama_role']
                ];
                if ($row['idrole'] == 1) {
                    header('Location: ../belakang/dashboard.php');
                } elseif ($row["idrole"] == 2) {
                    echo "anda adalah dokutah";
                }
                exit();
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Email tidak ditemukan!';
        }
        $stmt->close();
    } else {
        $error = 'Query error: ' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbarrshp.php'; ?>
<div class="container mt-5" style="max-width:400px;">
    <h2 class="mb-4">Login Admin</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Email</label>
            <input type="text" class="form-control" id="email" name="email" required autofocus>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>