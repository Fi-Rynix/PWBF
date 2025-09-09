<?php
include '../dbconnection.php';
require_once './class/user.php';

$db = new Connection();
$conn = $db->getConnection();

$query = "SELECT u.iduser, u.nama, r.idrole, r.nama_role, ru.status
          FROM user u
          LEFT JOIN role_user ru ON u.iduser = ru.iduser
          LEFT JOIN role r ON ru.idrole = r.idrole
          ORDER BY u.iduser, r.idrole";
$result = $conn->query($query);

$users = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['iduser'];
    if (!isset($users[$id])) {
        $user = new User();
        $user->set_user($row['iduser'], $row['nama'], '', '');
        $users[$id] = $user;
    }
    if ($row['nama_role']) {
        $role = new Role();
        $role->set_role($row['idrole'], $row['nama_role'], (bool)$row['status']);
        $users[$id]->set_role($role);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manajemen Role</title>
    <style>
      table {
        width: 100%;
        border-collapse: collapse;
      }
      th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
        vertical-align: top;
      }
      th {
        background-color: #f2f2f2;
      }
      .role-list {
        margin: 0;
        padding: 0;
        list-style: none;
      }
      .role-list li {
        margin-bottom: 4px;
      }
      .nonaktif { color: #888; }
      .aktif { color: #1436a3; font-weight: bold; }
    </style>
</head>
<body>
    <?php include './navbardashboard.php'; ?>
    <main>
      <table>
        <thead>
          <tr>
            <th>ID User</th>
            <th>Nama</th>
            <th>role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <?php $data = $user->get_user(); ?>
            <tr>
              <td><?php echo $data['iduser']; ?></td>
              <td><?php echo htmlspecialchars($data['nama']); ?></td>
              <td>
                <ul class="role-list">
                  <?php foreach ($data['role'] as $role): ?>
                    <li class="<?php echo $role['status'] ? 'aktif' : 'nonaktif'; ?>">
                      <?php echo htmlspecialchars($role['nama_role']); ?>
                      (<?php echo $role['status'] ? 'Aktif' : 'Non-Aktif'; ?>)
                    </li>
                  <?php endforeach; ?>
                </ul>
              </td>
              <td>
                <a href="./crud/editrole.php?id=<?php echo $data['iduser']; ?>">Edit Role</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </main>
</body>
</html>
