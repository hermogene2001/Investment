<?php
session_start();

// Ensure the user is logged in and has a 'client' role
if ($_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

include '../includes/db.php';

// Fetch the user's details from the session
$userId = $_SESSION['user_id'];

// Fetch the user's current information
$sql = "SELECT phone_number, fname, lname FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($phoneNumber, $firstName, $lastName);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPhoneNumber = $_POST['phone_number'];
    $newFirstName = $_POST['first_name'];
    $newLastName = $_POST['last_name'];

    // Update the user's information in the database
    $updateSql = "UPDATE users SET phone_number = ?, fname = ?, lname = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("sssi", $newPhoneNumber, $newFirstName, $newLastName, $userId);
    $updateStmt->execute();
    $updateStmt->close();

    // Optionally, you can store the updated info back into session
    $_SESSION['phone_number'] = $newPhoneNumber;

    echo "<script>alert('Profile updated successfully!'); window.location.href = '../views/account.php';</script>";
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #003f3c;
        }
        .container{
            background-color: #f8f9fa;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2>Edit Profile</h2>

    <form action="" method="POST">
        <div class="mb-3">
            <label for="phone_number" class="form-label">Phone Number</label>
            <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($phoneNumber); ?>" required>
        </div>

        <div class="mb-3">
            <label for="first_name" class="form-label">First Name</label>
            <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($firstName); ?>" required>
        </div>

        <div class="mb-3">
            <label for="last_name" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($lastName); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
        <a type="submit" class="btn btn-secondary" href="../views/account.php">Back To Settings</a>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
