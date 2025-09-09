<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user']['role'] != 1) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #fff;
      }
    </style>
  </head>

  <body>
    <?php include './navbardashboard.php'; ?>
    <main>
      <h1>Selamat datang, <?php echo $_SESSION['user']['nama']; ?>!</h1>
      <p>Anda login sebagai <?php echo $_SESSION['user']['namarole']; ?></p>
    </main>
  </body>
</html>