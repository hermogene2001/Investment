<?php
require_once('../includes/db.php');

// Get the phone query
$phone = isset($_GET['phone']) ? $_GET['phone'] : '';

$sql = "SELECT * FROM users WHERE role != 'admin'";
if (!empty($phone)) {
    $sql .= " AND phone_number LIKE ?";
}

$stmt = $conn->prepare($sql);

if (!empty($phone)) {
    $search = '%' . $phone . '%';
    $stmt->bind_param("s", $search);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($user = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $user['id'] . '</td>';
        echo '<td>' . $user['fname'] . ' ' . $user['lname'] . '</td>';
        echo '<td>' . $user['phone_number'] . '</td>';
        echo '<td>' . $user['referral_code'] . '</td>';
        echo '<td>' . $user['balance'] . '</td>';
        echo '<td>' . $user['role'] . '</td>';
        echo '<td>
            <button class="btn btn-primary btn-sm edit-btn" 
                data-id="' . $user['id'] . '" 
                data-phone="' . $user['phone_number'] . '" 
                data-role="' . $user['role'] . '" 
                data-balance="' . $user['balance'] . '">
                <i class="fas fa-edit"></i> Edit
            </button>
            <a href="../actions/delete_user.php?id=' . $user['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Delete user?\')">Delete</a>
            </td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="7">No users found</td></tr>';
}
$stmt->close();
$conn->close();
?>
