<?php
  include '../dbconnection.php';
  require_once './class/user.php';

  $db = new Connection();
  $conn = $db->getConnection();

  $query = "SELECT * FROM user";
  $result = $conn->query($query);

  $users = [];
  if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          $user = new User();
          $user->set_user($row['iduser'], $row['nama'], $row['email'], $row['password']);
          $users[] = $user;

          
      }
  }
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Data User</title>
    <style>
      table {
        width: 100%;
        border-collapse: collapse;
      }
      th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
      }
      th {
        background-color: #f2f2f2;
      }
    </style>
  </head>

  <body>
    <?php include './navbardashboard.php'; ?>
    <main>
      <button><a href="./crud/tambahuser.php">Tambah User</a></button>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($users as $user): ?>
            <?php $data = $user->get_user(); ?>
            <tr>
              <td><?php echo $data['iduser']; ?></td>
              <td><?php echo htmlspecialchars($data['nama']); ?></td>
              <td><?php echo htmlspecialchars($data['email']); ?></td>
              <td>
                <a href="./crud/edituser.php?id=<?php echo $data['iduser']; ?>">Edit</a>
                <a href="./crud/resetpassword.php?id=<?php echo $data['iduser']; ?>">Reset Password</a>
                <a href="./crud/resetpasswordrandom.php?id=<?php echo $data['iduser']; ?>">Password Random</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </main>
  </body>
</html>