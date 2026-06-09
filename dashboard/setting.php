<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php"); // Redirect to login page if not logged in
    exit();
}

// Include your database connection
include('../includes/db_connection.php');

// Fetch user information from the database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle profile picture update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile_picture'])) {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../assets/uploads/";
        $target_file = $target_dir . basename($_FILES['profile_picture']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                // Update profile picture in the database
                $update_sql = "UPDATE users SET profile_picture = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $target_file, $user_id);
                if ($update_stmt->execute()) {
                    $success_message = "Profile picture updated successfully!";
                    $user['profile_picture'] = $target_file; // Refresh user data
                } else {
                    $error_message = "Failed to update profile picture. Please try again.";
                }
                $update_stmt->close();
            } else {
                $error_message = "Failed to upload file. Please try again.";
            }
        } else {
            $error_message = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    } else {
        $error_message = "No file uploaded or an error occurred.";
    }
}

// Handle notification preferences update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_notifications'])) {
    $notifications = isset($_POST['notifications']) ? 1 : 0;

    // Update notification preferences in the database
    $update_sql = "UPDATE users SET notifications = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ii", $notifications, $user_id);
    if ($update_stmt->execute()) {
        $success_message = "Notification preferences updated successfully!";
        $user['notifications'] = $notifications; // Refresh user data
    } else {
        $error_message = "Failed to update notification preferences. Please try again.";
    }
    $update_stmt->close();
}

// Additional user data for the new content
$profilePicture = $user['profile_picture'];
$fname = $user['first_name'];
$lname = $user['last_name'];
$nameMissing = empty($fname) || empty($lname);
$phoneNumber = $user['phone_number'];
$referralCode = $user['referral_code'];
$balance = $user['balance'];
$referralBonus = $user['referral_bonus'];
$totalDailyIncome = 0; // Replace with actual logic to calculate daily income
$withdrawableAmount = 0; // Replace with actual logic to calculate withdrawable amount

// Social media links (replace with actual links from your database or config)
// Fetch the user's social media links from the database
$sql = "SELECT facebook, twitter, telegram, whatsapp FROM social_links";
$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($facebookLink, $twitterLink, $telegramLink, $whatsappLink);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Light Up Investment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
     <style>
         /* Main Styles and Variables */
:root {
  --primary-color: #2563eb;
  --primary-dark: #1d4ed8;
  --primary-light: #3b82f6;
  --secondary-color: #10b981;
  --danger-color: #ef4444;
  --warning-color: #f59e0b;
  --text-dark: #1f2937;
  --text-medium: #4b5563;
  --text-light: #9ca3af;
  --bg-light: #f9fafb;
  --bg-medium: #f3f4f6;
  --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --transition-speed: 0.3s;
}

body {
  font-family: 'Poppins', sans-serif;
  background-color: var(--bg-light);
  color: var(--text-dark);
  line-height: 1.6;
  padding-bottom: 70px; /* Space for fixed elements */
}

/* Container Layout */
.container {
  max-width: 1200px;
  padding: 2rem 1rem;
}

/* Page Header */
.container > h2 {
  font-size: 2rem;
  font-weight: 700;
  color: var(--primary-color);
  margin-bottom: 1.5rem;
  border-bottom: 2px solid var(--primary-light);
  padding-bottom: 0.5rem;
  position: relative;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* Alert Messages */
.alert {
  border-radius: 0.5rem;
  padding: 1rem;
  margin-bottom: 1.5rem;
  border: none;
  font-weight: 500;
  animation: slideDown 0.4s ease-out;
}

.alert-success {
  background-color: rgba(16, 185, 129, 0.15);
  color: var(--secondary-color);
  border-left: 4px solid var(--secondary-color);
}

.alert-danger {
  background-color: rgba(239, 68, 68, 0.15);
  color: var(--danger-color);
  border-left: 4px solid var(--danger-color);
}

.alert-warning {
  background-color: rgba(245, 158, 11, 0.15);
  color: var(--warning-color);
  border-left: 4px solid var(--warning-color);
}

/* Profile Card */
.profile-card {
  background-color: white;
  border-radius: 1rem;
  padding: 2rem;
  box-shadow: var(--card-shadow);
  margin-bottom: 2rem;
  transition: transform var(--transition-speed), box-shadow var(--transition-speed);
}

.profile-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.profile-card h2 {
  font-size: 1.75rem;
  color: var(--primary-color);
  margin-bottom: 1.5rem;
  font-weight: 600;
}

/* Profile Picture */
.profile-picture {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  border: 4px solid var(--primary-light);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: transform var(--transition-speed);
}

.profile-picture:hover {
  transform: scale(1.05);
}

/* Profile Picture Upload Form */
.form-group {
  margin-bottom: 1.5rem;
}

.form-control {
  border: 1px solid var(--text-light);
  border-radius: 0.5rem;
  padding: 0.75rem;
  transition: border-color var(--transition-speed), box-shadow var(--transition-speed);
}

.form-control:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
}

/* Progress Bar */
.progress {
  height: 0.75rem;
  border-radius: 1rem;
  background-color: var(--bg-medium);
  margin: 1.5rem 0;
  overflow: hidden;
}

.progress-bar {
  background-color: var(--primary-color);
  border-radius: 1rem;
  transition: width 1s ease;
}

/* Profile Information */
.profile-info {
  display: flex;
  justify-content: space-between;
  padding: 0.75rem 0;
  border-bottom: 1px solid var(--bg-medium);
  align-items: center;
}

.profile-info:last-child {
  border-bottom: none;
}

.profile-info strong {
  color: var(--text-medium);
  font-weight: 600;
}

.balance {
  font-weight: 700;
  font-size: 1.1rem;
}

.text-primary {
  color: var(--primary-color) !important;
}

.text-success {
  color: var(--secondary-color) !important;
}

/* Buttons */
.btn {
  border-radius: 0.5rem;
  padding: 0.75rem 1.5rem;
  font-weight: 600;
  transition: all var(--transition-speed);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-size: 0.875rem;
}

.btn-primary {
  background-color: var(--primary-color);
  border-color: var(--primary-color);
}

.btn-primary:hover, .btn-primary:focus {
  background-color: var(--primary-dark);
  border-color: var(--primary-dark);
  transform: translateY(-2px);
  box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);
}

/* Account Actions */
.account-action {
  margin-top: 2rem;
}

.action-card {
  background-color: white;
  border-radius: 0.75rem;
  height: 100%;
  transition: transform var(--transition-speed), box-shadow var(--transition-speed);
}

.action-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.action-link {
  color: var(--text-medium);
  text-decoration: none;
  transition: color var(--transition-speed);
  padding: 0.75rem;
  border-radius: 0.5rem;
}

.action-link:hover {
  color: var(--primary-color);
  background-color: var(--bg-medium);
}

.action-link i {
  color: var(--primary-color);
  transition: transform var(--transition-speed);
}

.action-link:hover i {
  transform: scale(1.2);
}

/* Call Center Icon */
.call-center-icon {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 1000;
}

.call-center-icon .btn {
  width: 60px;
  height: 60px;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  transition: transform var(--transition-speed);
}

.call-center-icon .btn:hover {
  transform: scale(1.1);
}

.call-center-icon .btn i {
  font-size: 1.5rem;
}

/* Social Media Modal */
.modal-content {
  border-radius: 1rem;
  border: none;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.modal-header {
  border-bottom: 2px solid var(--primary-light);
  padding: 1.5rem;
}

.modal-header .modal-title {
  color: var(--primary-color);
  font-weight: 600;
}

.modal-body {
  padding: 2rem;
}

.modal-body .btn {
  margin: 0.5rem;
  transition: all var(--transition-speed);
}

.modal-body .btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Animations */
@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

/* Loading Animation for Progress Bar */
.progress-bar {
  position: relative;
  overflow: hidden;
}

.progress-bar::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
  animation: progressShimmer 2s infinite;
}

@keyframes progressShimmer {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

/* Make elements fade in when they appear */
.profile-card, .action-card {
  animation: fadeIn 0.6s ease-out;
}

/* Responsive Design */
@media (max-width: 992px) {
  .container {
    padding: 1.5rem 1rem;
  }
  
  .profile-card {
    padding: 1.5rem;
  }
}

@media (max-width: 768px) {
  .profile-info {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .profile-info .balance {
    margin-top: 0.5rem;
  }
  
  .action-card {
    margin-bottom: 1.5rem;
  }
}

@media (max-width: 576px) {
  .profile-picture {
    width: 100px;
    height: 100px;
  }
  
  .container > h2 {
    font-size: 1.75rem;
  }
  
  .profile-card h2 {
    font-size: 1.5rem;
  }
  
  .btn {
    width: 100%;
    margin-bottom: 0.5rem;
  }
  
  .call-center-icon {
    bottom: 10px;
    right: 10px;
  }
  
  .call-center-icon .btn {
    width: 50px;
    height: 50px;
  }
}
     </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include 'nav.php'; ?>

    <!-- Settings Section -->
    <div class="container">
        <h2>Settings</h2>
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Account Information -->
        <div class="profile-card">
            <h2 class="text-center">Account Information</h2>

            <!-- Profile Picture -->
            <div class="text-center mb-3">
                <?php if ($profilePicture): ?>
                    <img src="<?php echo htmlspecialchars($profilePicture); ?>" class="profile-picture" alt="Profile Picture">
                <?php else: ?>
                    <img src="../assets/images/default_profile.jpg" class="profile-picture" alt="Default Profile Picture">
                <?php endif; ?>
            </div>

            <!-- Profile Picture Update Form -->
            <div class="text-center mb-4">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="profile_picture">Upload New Profile Picture</label>
                        <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*" required>
                    </div>
                    <button type="submit" name="update_profile_picture" class="btn btn-primary">Update Profile Picture</button>
                </form>
            </div>

            <!-- Profile Completeness Progress -->
            <div class="progress mb-3">
                <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <?php if ($nameMissing): ?>
                <div class="alert alert-warning text-center" role="alert">
                    Your name is missing. Please <a href="profile.php" class="alert-link">update your profile</a>.
                </div>
            <?php endif; ?>

            <div class="profile-info">
                <strong>Names:</strong> 
                <?php 
                echo $nameMissing ? "Please update your name" : htmlspecialchars($fname) . " " . htmlspecialchars($lname); 
                ?>
            </div>

            <div class="profile-info">
                <strong>Phone Number:</strong> <span class="balance text-primary"><?php echo htmlspecialchars($phoneNumber); ?></span>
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

            <div class="profile-info">
                <strong>Current Compound Balance:</strong>
                <span class="balance text-success">RWF <?php echo number_format($withdrawableAmount, 2); ?></span>
            </div>

            <!-- Transfer Button -->
            <div class="text-center mt-3">
                <form action="transfer_balance.php" method="POST" id="transferForm">
                    <input type="hidden" name="withdrawable_amount" value="<?php echo $withdrawableAmount; ?>">
                    <button type="button" class="btn btn-primary" onclick="confirmTransfer()">
                        Transfer to Main Balance
                    </button>
                </form>
            </div>

            <hr>

            <!-- Account Actions -->
            <div class="account-action row text-center">
                <!-- Column 1 -->
                <div class="col-md-4 mb-4">
                    <div class="action-card p-3 shadow-sm">
                        <a href="profile.php" class="action-link d-block mb-3">
                            <i class="fas fa-lock fa-2x mb-2"></i><br>
                            Change Password
                        </a>
                        <a href="binding_bank.php" class="action-link d-block mb-3">
                            <i class="fas fa-university fa-2x mb-2"></i><br>
                            Manage Bank Details
                        </a>
                        <a href="transaction_history.php" class="action-link d-block">
                            <i class="fas fa-history fa-2x mb-2"></i><br>
                            View Transaction History
                        </a>
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="col-md-4 mb-4">
                    <div class="action-card p-3 shadow-sm">
                        <a href="invite.php" class="action-link d-block mb-3">
                            <i class="fas fa-user-friends fa-2x mb-2"></i><br>
                            Invite Friends
                        </a>
                        <a href="recharge.php" class="action-link d-block mb-3">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i><br>
                            Recharge
                        </a>
                        <a href="withdrawal.php" class="action-link d-block">
                            <i class="fas fa-minus-circle fa-2x mb-2"></i><br>
                            Withdrawal
                        </a>
                    </div>
                </div>

                <!-- Column 3 -->
                <div class="col-md-4 mb-4">
                    <div class="action-card p-3 shadow-sm">
                        <a href="my_wallet.php" class="action-link d-block mb-3">
                            <i class="fas fa-wallet fa-2x mb-2"></i><br>
                            My Wallet
                        </a>
                        <a href="my_team.php" class="action-link d-block mb-3">
                            <i class="fas fa-users fa-2x mb-2"></i><br>
                            My Team
                        </a>
                        <a href="profile.php" class="action-link d-block">
                            <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Social Media Links -->
    <div class="call-center-icon">
        <button class="btn btn-primary rounded-circle" id="showSocialLinks">
            <i class="fas fa-headset"></i>
        </button>
    </div>

    <!-- Social Media Modal -->
    <div class="modal fade" id="socialLinksModal" tabindex="-1" aria-labelledby="socialLinksModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="socialLinksModalLabel">Contact Us on Social Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <?php if (!empty($facebookLink)): ?>
                        <a href="<?php echo htmlspecialchars($facebookLink); ?>" target="_blank" class="btn btn-outline-primary btn-sm m-2">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                    <?php endif; ?>
          <?php if (!empty($twitterLink)): ?>
            <a href="<?php echo htmlspecialchars($twitterLink); ?>" target="_blank" class="btn btn-outline-info btn-sm m-2">
              <i class="fab fa-twitter"></i> Twitter
            </a>
          <?php endif; ?>
          <?php if (!empty($telegramLink)): ?>
            <a href="<?php echo htmlspecialchars($telegramLink); ?>" target="_blank" class="btn btn-outline-primary btn-sm m-2">
              <i class="fab fa-telegram"></i> Telegram
            </a>
          <?php endif; ?>
          <?php if (!empty($whatsappLink)): ?>
            <a href="<?php echo htmlspecialchars($whatsappLink); ?>" target="_blank" class="btn btn-outline-success btn-sm m-2">
              <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<!-- Footer -->
<?php include "footer.php"; ?>
  <!-- Bootstrap JS and jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show the modal when the Call Center icon is clicked
    document.getElementById('showSocialLinks').addEventListener('click', function () {
      var socialLinksModal = new bootstrap.Modal(document.getElementById('socialLinksModal'), {});
      socialLinksModal.show();
    });

    function confirmTransfer() {
      var withdrawableAmount = <?php echo $withdrawableAmount; ?>;
      var confirmation = confirm("Are you sure you want to transfer " + withdrawableAmount + " RWF to your main balance?");
      if (confirmation) {
        document.getElementById('transferForm').submit();
      }
    }
  </script>
</body>
</html>