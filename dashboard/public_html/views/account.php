<?php
session_start();

// Ensure the user is logged in and has a 'client' role
if ($_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

// Fetch the user's details from the session
$phoneNumber = $_SESSION['phone_number'];
$referralCode = $_SESSION['referral_code'];
$userId = $_SESSION['user_id'];

include '../includes/db.php'; // Include database connection
include '../includes/function.php'; // Include helper functions

// Fetch the user's balance, referral bonus, first name, and last name from the users table
$sql = "SELECT balance, referral_bonus, fname, lname FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($balance, $referralBonus, $fname, $lname);
$stmt->fetch();
$stmt->close();

// Fetch the total profit (daily income) from the investments table
$sql = "SELECT SUM(daily_profit) as total_daily_income FROM investments WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($totalDailyIncome);
$stmt->fetch();
$stmt->close();

// Fetch the user's social media links from the database
$sql = "SELECT facebook, twitter, telegram, whatsapp FROM social_links";
$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($facebookLink, $twitterLink, $linkedinLink, $instagramLink);
$stmt->fetch();
$stmt->close();

// Close the connection
$conn->close();

// Check if name is missing
$nameMissing = empty($fname) || empty($lname);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Information | alphainvestment</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #003f3c;
        }
        .profile-card {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
        }
        .profile-info {
            font-size: 16px;
            margin-bottom: 15px;
        }
        .account-action {
            padding: 10px;
        }
        .action-link {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            text-decoration: none;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .balance {
            font-size: 22px;
            font-weight: bold;
        }
        .logout-btn {
            margin-top: 20px;
        }
        .container {
            margin-bottom: 50px;
        }
        /* Fixed social media buttons */
        .social-media-links {
            position: fixed;
            bottom: 70px;
            right: 0%;
            transform: translateX(-50%);
            z-index: 1000;
        }
        .social-media-links a {
            margin: 0 10px;
            font-size: 24px;
            color: white;
            padding: 10px;
            border-radius: 50%;
        }
        .social-media-links a:hover {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-card">
        <h2 class="text-center">Account Information</h2>

        <?php if ($nameMissing): ?>
            <div class="alert alert-warning text-center" role="alert">
                Your name is missing. Please <a href="../actions/edit_profile.php" class="alert-link">update your profile</a>.
            </div>
        <?php endif; ?>

        <div class="profile-info">
            <strong>Names:</strong> 
            <?php 
            echo $nameMissing ? "Please update your name" : htmlspecialchars($fname) . " " . htmlspecialchars($lname); 
            ?>
        </div>

        <div class="profile-info">
            <strong>Phone Number:</strong> <span class="balance text-warning"><?php echo htmlspecialchars($phoneNumber); ?></span>
        </div>

        <div class="profile-info">
            <strong>Referral Code:</strong> <?php echo htmlspecialchars($referralCode); ?>
        </div>

        <div class="profile-info">
            <strong>Account Balance:</strong>
            <span class="balance">RWF <?php echo number_format($balance, 2); ?></span>
        </div>

        <div class="profile-info">
            <strong>Project Revenue (Daily Income):</strong>
            <span class="balance">RWF <?php echo number_format($totalDailyIncome, 2); ?></span>
        </div>

        <div class="profile-info">
            <strong>Invitation Income:</strong>
            <span class="balance">RWF <?php echo number_format($referralBonus, 2); ?></span>
        </div>

        <hr>

        <!-- Account actions -->
        <div class="account-action row">
            <div class="col-md-4">
                <a href="change_password.php" class="action-link"><i class="fas fa-lock"></i> Change Password</a>
                <a href="binding_bank.php" class="action-link"><i class="fas fa-university"></i> Manage Bank Details</a>
                <a href="transaction_history.php" class="action-link"><i class="fas fa-history"></i> View Transaction History</a>
            </div>
            <div class="col-md-4">
                <a href="invite.php" class="action-link"><i class="fas fa-user-friends"></i> Invite Friends</a>
                <a href="recharge.php" class="action-link"><i class="fas fa-plus-circle"></i> Recharge</a>
                <a href="withdrawal.php" class="action-link"><i class="fas fa-minus-circle"></i> Withdrawal</a>
            </div>
            <div class="col-md-4">
                <a href="my_wallet.php" class="action-link"><i class="fas fa-wallet"></i> My Wallet</a>
                <a href="my_team.php" class="action-link"><i class="fas fa-users"></i> My Team</a>
                <a href="../actions/edit_profile.php" class="action-link"><i class="fas fa-user-edit"></i> Edit Profile</a>
            </div>
        </div>

        <!-- Logout Button -->
        <div class="text-center logout-btn">
            <a href="../actions/logout.php" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<!-- Fixed Social Media Links -->
<div class="social-media-links">
   <?php include 'Fetch_Links.php';
   ?>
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
