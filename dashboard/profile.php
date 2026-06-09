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

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $phone_number = htmlspecialchars($_POST['phone_number']);

    // Update profile in the database
    $update_sql = "UPDATE users SET first_name = ?, last_name = ?, phone_number = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $first_name, $last_name, $phone_number, $user_id);
    if ($update_stmt->execute()) {
        $success_message = "Profile updated successfully!";
        // Refresh user data
        $user['first_name'] = $first_name;
        $user['last_name'] = $last_name;
        $user['phone_number'] = $phone_number;
    } else {
        $error_message = "Failed to update profile. Please try again.";
    }
    $update_stmt->close();
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verify current password
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            // Update password in the database
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $hashed_password, $user_id);
            if ($update_stmt->execute()) {
                $success_message = "Password changed successfully!";
            } else {
                $error_message = "Failed to change password. Please try again.";
            }
            $update_stmt->close();
        } else {
            $error_message = "New passwords do not match.";
        }
    } else {
        $error_message = "Current password is incorrect.";
    }
}

// Calculate account metrics
$account_age = "N/A";
if (isset($user['created_at'])) {
    $created_date = new DateTime($user['created_at']);
    $current_date = new DateTime();
    $interval = $created_date->diff($current_date);
    $account_age = $interval->format('%a days');
}

// Fetch total investments (mock data, replace with actual query)
$total_investments = 0;
$investment_sql = "SELECT SUM(amount) as total FROM investments WHERE user_id = ?";
if ($conn->prepare($investment_sql)) {
    $inv_stmt = $conn->prepare($investment_sql);
    $inv_stmt->bind_param("i", $user_id);
    $inv_stmt->execute();
    $inv_result = $inv_stmt->get_result();
    $inv_data = $inv_result->fetch_assoc();
    if ($inv_data && $inv_data['total']) {
        $total_investments = $inv_data['total'];
    }
    $inv_stmt->close();
}

// Fetch total earnings (mock data, replace with actual query)
$total_earnings = 0;
$earnings_sql = "SELECT SUM(amount) as total FROM investments WHERE user_id = ?";
if ($conn->prepare($earnings_sql)) {
    $earn_stmt = $conn->prepare($earnings_sql);
    $earn_stmt->bind_param("i", $user_id);
    $earn_stmt->execute();
    $earn_result = $earn_stmt->get_result();
    $earn_data = $earn_result->fetch_assoc();
    if ($earn_data && $earn_data['total']) {
        $total_earnings = $earn_data['total'];
    }
    $earn_stmt->close();
}

// Get total referrals
$referrals_count = 0;
$ref_sql = "SELECT COUNT(*) as total FROM users WHERE invitation_code = ?";
if ($conn->prepare($ref_sql)) {
    $ref_stmt = $conn->prepare($ref_sql);
    $ref_stmt->bind_param("s", $user['referral_code']);
    $ref_stmt->execute();
    $ref_result = $ref_stmt->get_result();
    $ref_data = $ref_result->fetch_assoc();
    if ($ref_data) {
        $referrals_count = $ref_data['total'];
    }
    $ref_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Profile |  King Investment</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #1e3c72;
      --secondary-color: #2a5298;
      --accent-color: #4CAF50;
      --light-gray: #f5f5f5;
      --dark-gray: #333;
      --medium-gray: #6c757d;
      --card-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
      --card-hover-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
      --card-border-radius: 15px;
      --input-border-radius: 8px;
    }

    body {
      background-color: var(--light-gray);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-top: 70px;
      color: #444;
    }

    .profile-container {
      max-width: 1200px;
      padding: 30px;
      background-color: white;
      border-radius: var(--card-border-radius);
      box-shadow: var(--card-shadow);
      margin-bottom: 80px;
    }

    .profile-header {
      display: flex;
      align-items: center;
      margin-bottom: 40px;
      padding-bottom: 20px;
      border-bottom: 1px solid #eee;
    }

    .profile-avatar {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2.5rem;
      font-weight: bold;
      margin-right: 20px;
    }

    .profile-title {
      flex-grow: 1;
    }

    .profile-title h2 {
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 5px;
    }

    .profile-subtitle {
      color: var(--medium-gray);
      font-size: 1.1rem;
    }

    .stats-card {
      background-color: white;
      border-radius: var(--card-border-radius);
      box-shadow: var(--card-shadow);
      padding: 20px;
      margin-bottom: 25px;
      transition: transform 0.3s, box-shadow 0.3s;
      height: 100%;
    }

    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--card-hover-shadow);
    }

    .stats-icon {
      background-color: rgba(30, 60, 114, 0.1);
      color: var(--primary-color);
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 15px;
    }

    .stats-value {
      font-size: 1.8rem;
      font-weight: bold;
      color: var(--primary-color);
      margin-bottom: 8px;
    }

    .stats-label {
      color: var(--medium-gray);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .profile-section {
      background-color: white;
      border-radius: var(--card-border-radius);
      box-shadow: var(--card-shadow);
      margin-bottom: 25px;
      overflow: hidden;
    }

    .section-header {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 15px 20px;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .section-body {
      padding: 25px;
    }

    .profile-info-item {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .info-label {
      width: 140px;
      color: var(--medium-gray);
      font-size: 0.95rem;
    }

    .info-value {
      flex-grow: 1;
      font-weight: 500;
      color: var(--dark-gray);
    }

    .form-floating {
      margin-bottom: 20px;
    }

    .form-floating > .form-control {
      padding: 1.5rem 0.75rem;
      height: calc(3.5rem + 2px);
      border-radius: var(--input-border-radius);
    }

    .form-floating > label {
      padding: 1rem 0.75rem;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border: none;
      padding: 12px 20px;
      font-weight: 600;
      border-radius: var(--input-border-radius);
      transition: all 0.3s;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--medium-gray);
      cursor: pointer;
      z-index: 10;
    }

    .tab-navigation {
      display: flex;
      margin-bottom: 25px;
      background-color: white;
      border-radius: var(--card-border-radius);
      overflow: hidden;
      box-shadow: var(--card-shadow);
    }

    .tab-item {
      flex: 1;
      text-align: center;
      padding: 15px;
      cursor: pointer;
      transition: all 0.3s;
      font-weight: 500;
      color: var(--medium-gray);
      border-bottom: 3px solid transparent;
    }

    .tab-item.active {
      color: var(--primary-color);
      border-bottom-color: var(--primary-color);
      background-color: rgba(30, 60, 114, 0.05);
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    .alert {
      border-radius: var(--card-border-radius);
      padding: 15px 20px;
      margin-bottom: 25px;
      border: none;
    }

    .alert-success {
      background-color: rgba(76, 175, 80, 0.1);
      color: #2e7d32;
    }

    .alert-danger {
      background-color: rgba(244, 67, 54, 0.1);
      color: #d32f2f;
    }

    @media (max-width: 768px) {
      .profile-header {
        flex-direction: column;
        text-align: center;
      }
      
      .profile-avatar {
        margin-right: 0;
        margin-bottom: 15px;
      }
      
      .info-label {
        width: 100px;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <?php include 'nav.php';?>

  <!-- Profile Section -->
  <div class="container profile-container">
    <!-- Success/Error Messages -->
    <?php if (isset($success_message)): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
      </div>
    <?php endif; ?>
    <?php if (isset($error_message)): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
      </div>
    <?php endif; ?>

    <!-- Profile Header -->
    <div class="profile-header">
      <div class="profile-avatar">
        <?php echo substr(htmlspecialchars($user['first_name']), 0, 1) . substr(htmlspecialchars($user['last_name']), 0, 1); ?>
      </div>
      <div class="profile-title">
        <h2><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
        <div class="profile-subtitle">Member since <?php echo isset($user['created_at']) ? date('F Y', strtotime($user['created_at'])) : 'N/A'; ?></div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
      <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-wallet"></i>
          </div>
          <div class="stats-value">RWF <?php echo number_format($user['balance'], 2); ?></div>
          <div class="stats-label">Available Balance</div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <div class="stats-value">RWF <?php echo number_format($total_investments, 2); ?></div>
          <div class="stats-label">Total Invested</div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-coins"></i>
          </div>
          <div class="stats-value">RWF <?php echo number_format($total_earnings, 2); ?></div>
          <div class="stats-label">Total Earnings</div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="stats-value"><?php echo $referrals_count; ?></div>
          <div class="stats-label">Referrals</div>
        </div>
      </div>
    </div>

    <!-- Tab Navigation -->
    <div class="tab-navigation">
      <div class="tab-item active" data-tab="personal-info">
        <i class="fas fa-user me-2"></i>Personal Info
      </div>
      <div class="tab-item" data-tab="update-profile">
        <i class="fas fa-edit me-2"></i>Edit Profile
      </div>
      <div class="tab-item" data-tab="security">
        <i class="fas fa-lock me-2"></i>Security
      </div>
    </div>

    <!-- Personal Info Tab -->
    <div class="tab-content active" id="personal-info">
      <div class="profile-section">
        <div class="section-header">
          <i class="fas fa-id-card me-2"></i>Personal Information
        </div>
        <div class="section-body">
          <div class="profile-info-item">
            <div class="info-label">Full Name</div>
            <div class="info-value"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></div>
          </div>
          <div class="profile-info-item">
            <div class="info-label">Email</div>
            <div class="info-value"><?php echo htmlspecialchars($user['email'] ?? 'Not set'); ?></div>
          </div>
          <div class="profile-info-item">
            <div class="info-label">Phone Number</div>
            <div class="info-value"><?php echo htmlspecialchars($user['phone_number']); ?></div>
          </div>
          <div class="profile-info-item">
            <div class="info-label">Referral Code</div>
            <div class="info-value">
              <span class="badge bg-primary"><?php echo htmlspecialchars($user['referral_code']); ?></span>
              <a href="invite.php" class="btn btn-sm btn-outline-primary ms-2">
                <i class="fas fa-share-alt me-1"></i>Share
              </a>
            </div>
          </div>
          <div class="profile-info-item">
            <div class="info-label">Account Age</div>
            <div class="info-value"><?php echo $account_age; ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Update Profile Tab -->
    <div class="tab-content" id="update-profile">
      <div class="profile-section">
        <div class="section-header">
          <i class="fas fa-user-edit me-2"></i>Update Your Profile
        </div>
        <div class="section-body">
          <form method="POST" action="">
            <div class="row">
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" placeholder="First Name" required>
                  <label for="first_name">First Name</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" placeholder="Last Name" required>
                  <label for="last_name">Last Name</label>
                </div>
              </div>
            </div>
            <div class="form-floating">
              <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>" placeholder="Phone Number" required>
              <label for="phone_number">Phone Number</label>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary w-100">
              <i class="fas fa-save me-2"></i>Update Profile
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Security Tab -->
    <div class="tab-content" id="security">
      <div class="profile-section">
        <div class="section-header">
          <i class="fas fa-shield-alt me-2"></i>Change Password
        </div>
        <div class="section-body">
          <form method="POST" action="">
            <div class="form-floating position-relative">
              <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Current Password" required>
              <label for="current_password">Current Password</label>
              <button type="button" class="password-toggle" data-target="current_password">
                <i class="far fa-eye-slash"></i>
              </button>
            </div>
            <div class="form-floating position-relative">
              <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New Password" required>
              <label for="new_password">New Password</label>
              <button type="button" class="password-toggle" data-target="new_password">
                <i class="far fa-eye-slash"></i>
              </button>
            </div>
            <div class="form-floating position-relative">
              <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
              <label for="confirm_password">Confirm New Password</label>
              <button type="button" class="password-toggle" data-target="confirm_password">
                <i class="far fa-eye-slash"></i>
              </button>
            </div>
            <div class="password-strength-meter mb-3" id="password-strength">
              <div class="progress" style="height: 6px;">
                <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <small class="text-muted">Password strength: <span id="strength-text">Too weak</span></small>
            </div>
            <button type="submit" name="change_password" class="btn btn-primary w-100">
              <i class="fas fa-lock me-2"></i>Change Password
            </button>
          </form>
        </div>
      </div>
      
      <div class="profile-section mt-4">
        <div class="section-header">
          <i class="fas fa-history me-2"></i>Account Activity
        </div>
        <div class="section-body">
          <p class="text-muted">Recent account activity will be displayed here.</p>
          <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>No recent activity to display.
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <?php include "footer.php"; ?>

  <!-- Bootstrap JS and jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Custom JavaScript -->
  <script>
    // Tab Navigation
    document.querySelectorAll('.tab-item').forEach(tab => {
      tab.addEventListener('click', function() {
        // Remove active class from all tabs
        document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked tab
        this.classList.add('active');
        
        // Show corresponding content
        const tabId = this.getAttribute('data-tab');
        document.getElementById(tabId).classList.add('active');
      });
    });
    
    // Password Toggle
    document.querySelectorAll('.password-toggle').forEach(toggle => {
      toggle.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const passwordInput = document.getElementById(targetId);
        const icon = this.querySelector('i');
        
        // Toggle password visibility
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          icon.classList.remove('fa-eye-slash');
          icon.classList.add('fa-eye');
        } else {
          passwordInput.type = 'password';
          icon.classList.remove('fa-eye');
          icon.classList.add('fa-eye-slash');
        }
      });
    });
    
    // Password Strength Meter
    document.getElementById('new_password').addEventListener('input', function() {
      const password = this.value;
      let strength = 0;
      
      // Calculate password strength
      if (password.length >= 8) strength += 25;
      if (/[A-Z]/.test(password)) strength += 25;
      if (/[0-9]/.test(password)) strength += 25;
      if (/[^A-Za-z0-9]/.test(password)) strength += 25;
      
      // Update progress bar
      const progressBar = document.querySelector('#password-strength .progress-bar');
      progressBar.style.width = strength + '%';
      
      // Update text
      const strengthText = document.getElementById('strength-text');
      if (strength < 25) {
        strengthText.textContent = 'Too weak';
        progressBar.className = 'progress-bar bg-danger';
      } else if (strength < 50) {
        strengthText.textContent = 'Weak';
        progressBar.className = 'progress-bar bg-warning';
      } else if (strength < 75) {
        strengthText.textContent = 'Good';
        progressBar.className = 'progress-bar bg-info';
      } else {
        strengthText.textContent = 'Strong';
        progressBar.className = 'progress-bar bg-success';
      }
    });
    
    // Password Confirmation Validation
    document.getElementById('confirm_password').addEventListener('input', function() {
      const newPassword = document.getElementById('new_password').value;
      if (this.value !== newPassword) {
        this.setCustomValidity('Passwords do not match');
      } else {
        this.setCustomValidity('');
      }
    });
  </script>
</body>
</html>