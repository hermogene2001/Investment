<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../includes/db.php';

// Retrieve the logged-in user's referral code from the session
$userId = $_SESSION['user_id'];

// Fetch the user's referral code from the database
$sql = "SELECT referral_code FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($referralCode);
$stmt->fetch();
$stmt->close();

// Fetch all users whose invitation_code matches the logged-in user's referral_code
$sql = "SELECT id, phone_number, created_at FROM users WHERE invitation_code = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $referralCode);
$stmt->execute();
$result = $stmt->get_result();
$teamMembers = [];
while ($row = $result->fetch_assoc()) {
    $teamMembers[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Team</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome for icons (CDN via jsDelivr) -->
<link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #003f3c;
        }
        .team-card {
            margin-top: 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .team-card h4 {
            margin-bottom: 20px;
            color: #007bff;
        }

        .team-table {
            margin-top: 20px;
        }

        .team-table th, .team-table td {
            padding: 10px;
            text-align: center;
        }

        /* Fixed bottom navbar styles */
        .fixed-bottom {
            background-color: #f8f9fa;
            padding: 10px 0;
        }

        .fixed-bottom .nav-link {
            text-align: center;
            color: #343a40;
        }

        .fixed-bottom .nav-link i {
            font-size: 22px;
        }

        .fixed-bottom .nav-link:hover {
            color: #007bff;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="team-card">
        <h4>My Team</h4>

        <!-- Display a table of team members -->
        <table class="table table-bordered team-table">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Phone Number</th>
                    <th>Date Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($teamMembers) > 0): ?>
                    <?php foreach ($teamMembers as $member): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($member['id']); ?></td>
                            <td><?php echo htmlspecialchars($member['phone_number']); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($member['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">No team members found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Fixed Bottom Navbar -->
<nav class="navbar navbar-expand-lg navbar-light text-secondary bg-light fixed-bottom">
    <div class="container-fluid">
        <div class="row w-100 text-center">
            <div class="col-3 text-center">
                <a href="client_dashboard.php" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>Product</span>
                </a>
            </div>
            <div class="col-3 text-center">
                <a href="purchased.php" class="nav-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Purchased</span>
                </a>
            </div>
            <div class="col-3 text-center">
                <a href="invite.php" class="nav-link">
                    <i class="fas fa-user-friends"></i>
                    <span>Invite</span>
                </a>
            </div>
            <div class="col-3 text-center">
                <a href="account.php" class="nav-link">
                    <i class="fas fa-user"></i>
                    <span>Account</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
