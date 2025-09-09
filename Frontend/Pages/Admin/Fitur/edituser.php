<?php
include_once '../../dbconnection.php';
require_once '../class/user.php';

$db = new Connection();
$conn = $db->getConnection();

$id = $_GET['id'] ?? '';
$user = null;

if ($id) {
    $query = "SELECT * FROM user WHERE iduser=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $user = new User();
        $user->set_user($row['iduser'], $row['nama'], $row['email'], $row['password']);
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $nama_baru = $_POST['nama'];
    $user->set_user($user->get_user()['iduser'], $nama_baru, $user->get_user()['email'], $user->get_user()['password']);

    $query = "UPDATE user SET nama=? WHERE iduser=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $nama_baru, $user->get_user()['iduser']);
    $stmt->execute();
    $stmt->close();

    echo "Nama user berhasil diubah!";
    echo "<br><a href='../datauser.php'>Kembali</a>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 0; }
    .container { max-width: 400px; margin: 40px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); padding: 24px 32px; }
    h2 { text-align: center; color: #1436a3; margin-bottom: 24px; }
    label { font-weight: bold; color: #1436a3; margin-bottom: 8px; display: block; }
    input[type="text"] { width: 100%; padding: 8px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px; font-size: 15px; }
    button { width: 100%; padding: 10px; background: #1436a3; color: #fff; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; margin-top: 8px; transition: background 0.2s; }
    button:hover { background: #0d2477; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit User</h2>
    <?php if ($user): ?>
    <form method="POST">
      <input type="hidden" name="id" value="<?php echo $user->get_user()['iduser']; ?>">
      <label>Nama:</label>
      <input type="text" name="nama" value="<?php echo htmlspecialchars($user->get_user()['nama']); ?>" required>
      <button type="submit">Simpan Perubahan</button>
    </form>
    <?php else: ?>
      <p>User tidak ditemukan.</p>
    <?php endif; ?>
  </div>
</body>
</html>