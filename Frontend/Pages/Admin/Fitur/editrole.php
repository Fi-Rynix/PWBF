<?php
include '../../dbconnection.php';
require_once '../class/user.php';

$db = new Connection();
$conn = $db->getConnection();

$id = $_GET['id'] ?? '';
$roles = [];
$user_roles = [];

if ($id) {
    $query = "SELECT idrole, nama_role FROM role";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $role = new Role();
        $role->set_role($row['idrole'], $row['nama_role'], false);
        $roles[$row['idrole']] = $role;
    }

    $query = "SELECT idrole, status FROM role_user WHERE iduser = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $user_roles[$row['idrole']] = (bool)$row['status'];
    }
    $stmt->close();

    foreach ($user_roles as $idrole => $status) {
        if (isset($roles[$idrole])) {
            $roles[$idrole]->set_status($status);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_roles = $_POST['roles'] ?? [];
    $active_role = $_POST['active_role'] ?? '';

    $conn->query("DELETE FROM role_user WHERE iduser='$id'");

    foreach ($selected_roles as $rid) {
        $status = ($active_role == $rid) ? 1 : 0;
        $role = new Role();
        $role->set_role($rid, '', (bool)$status);
        $query = "INSERT INTO role_user (iduser, idrole, status) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iii', $id, $role->get_data()['idrole'], $status);
        $stmt->execute();
        $stmt->close();
    }

    echo "Role user berhasil diubah!";
    echo "<br><a href='../manajemenrole.php'>Kembali</a>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Role</title>
  <style>
        body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 500px;
      margin: 40px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      padding: 24px 32px;
    }
    h2 {
      text-align: center;
      color: #1436a3;
      margin-bottom: 24px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
    }
    th, td {
      padding: 10px 8px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background: #e9ecef;
      color: #1436a3;
    }
    tr:last-child td {
      border-bottom: none;
    }
    input[type="checkbox"], input[type="radio"] {
      transform: scale(1.2);
      margin-right: 8px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #1436a3;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 8px;
      transition: background 0.2s;
    }
    button:hover {
      background: #0d2477;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit Role</h2>
    <form method="POST">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
      <table>
        <tr>
          <th>Nama Role</th>
          <th>Pilih</th>
          <th>Role Aktif</th>
        </tr>
        <?php foreach ($roles as $role): ?>
        <tr>
          <td><?php echo htmlspecialchars($role->get_data()['nama_role']); ?></td>
          <td>
            <input type="checkbox" name="roles[]" value="<?php echo $role->get_data()['idrole']; ?>"
              <?php echo array_key_exists($role->get_data()['idrole'], $user_roles) ? 'checked' : ''; ?>>
          </td>
          <td>
            <input type="radio" name="active_role" value="<?php echo $role->get_data()['idrole']; ?>"
              <?php echo ($role->get_data()['status'] == true) ? 'checked' : ''; ?>>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
      <button type="submit">Simpan Perubahan</button>
    </form>
  </div>
</body>
</html>