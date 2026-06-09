<?php
require_once('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $phone_number = $_POST['phone_number'];
    $role = $_POST['role'];
    $balance = $_POST['balance'];

    $update_query = "UPDATE users SET phone_number = ?, role = ?, balance = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssdi", $phone_number, $role, $balance, $id);

    if ($stmt->execute()) {
        header('Location: ../admin/users.php?message=success');
    } else {
        header('Location: ../admin/users.php?message=error');
    }
    $stmt->close();
    $conn->close();
}
?>
