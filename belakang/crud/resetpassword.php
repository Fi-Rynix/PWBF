<?php
include "../../dbconnection.php";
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

if ($user) {
    $password_baru = password_hash("123456", PASSWORD_DEFAULT);
    $user->set_user($user->get_user()['iduser'], $user->get_user()['nama'], $user->get_user()['email'], $password_baru);

    $query = "UPDATE user SET password=? WHERE iduser=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $user->get_user()['password'], $user->get_user()['iduser']);
    $stmt->execute();
    $stmt->close();

    echo "Password berhasil direset ke: <b>123456</b>";
    echo "<br><a href='../datauser.php'>Kembali</a>";
} else {
    echo "ID user tidak ditemukan!";
}
?>