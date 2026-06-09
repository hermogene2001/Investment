<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

include '../includes/db_connection.php';

$userId = $_SESSION['user_id'];
$successMessage = $errorMessage = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize user input
    $bankName = trim($_POST['bank_name']);
    $accountNumber = trim($_POST['account_number']);
    $accountHolder = trim($_POST['account_holder']);

    // Validate input
    if (empty($bankName) || empty($accountNumber) || empty($accountHolder)) {
        $errorMessage = "All fields are required.";
    } elseif (!preg_match("/^[0-9]{10,}$/", $accountNumber)) {
        $errorMessage = "Account number must be at least 10 digits.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $accountHolder)) {
        $errorMessage = "Account holder name can only contain letters and spaces.";
    } else {
        // Insert or update bank details
        $sql = "REPLACE INTO user_banks (user_id, bank_name, account_number, account_holder) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $userId, $bankName, $accountNumber, $accountHolder);

        if ($stmt->execute()) {
            $successMessage = "Bank details successfully updated!";
        } else {
            $errorMessage = "Failed to update bank details. Please try again.";
        }
        $stmt->close();
    }
}

// Fetch existing bank details
$sql = "SELECT bank_name, account_number, account_holder FROM user_banks WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($bankName, $accountNumber, $accountHolder);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bind Bank Account</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">

    <style>
 /* Main Styles and Variables - Matching the settings page */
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
  padding-bottom: 70px;
}

/* Bank Card Styles */
.bank-card {
  max-width: 600px;
  margin: 2rem auto;
  background-color: white;
  border-radius: 1rem;
  margin-top: 5rem;
  padding: 2rem;
  box-shadow: var(--card-shadow);
  transition: transform var(--transition-speed), box-shadow var(--transition-speed);
  animation: fadeIn 0.6s ease-out;
}

.bank-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.bank-card h4 {
  color: var(--primary-color);
  font-weight: 700;
  margin-bottom: 1.5rem;
  padding-bottom: 0.75rem;
  border-bottom: 2px solid var(--primary-light);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* Info Text Styles */
.info-text {
  background-color: rgba(59, 130, 246, 0.1);
  border-left: 4px solid var(--primary-color);
  padding: 1rem;
  border-radius: 0.5rem;
  margin-bottom: 1.5rem;
  transition: transform var(--transition-speed);
}

.info-text:hover {
  transform: translateX(5px);
}

.info-text strong {
  display: block;
  color: var(--primary-color);
  margin-bottom: 0.5rem;
  font-weight: 600;
}

.info-text p {
  color: var(--text-medium);
  margin-bottom: 0;
  font-size: 0.95rem;
}

/* Form Styles */
form {
  margin-top: 1.5rem;
}

.form-label {
  color: var(--text-medium);
  font-weight: 600;
  margin-bottom: 0.5rem;
  display: block;
}

.form-control {
  border: 1px solid var(--text-light);
  border-radius: 0.5rem;
  padding: 0.75rem;
  transition: all var(--transition-speed);
  font-size: 1rem;
}

.form-control:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
}

select.form-control {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234b5563' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 1rem center;
  background-size: 16px 12px;
  padding-right: 2.5rem;
}

/* Button Styles */
.btn {
  border-radius: 0.5rem;
  padding: 0.75rem 1.5rem;
  font-weight: 600;
  transition: all var(--transition-speed);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-size: 0.95rem;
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

/* Alert Styles */
.alert {
  border-radius: 0.5rem;
  padding: 1rem;
  margin-bottom: 1.5rem;
  border: none;
  font-weight: 500;
  animation: slideIn 0.4s ease-out;
  position: relative;
  overflow: hidden;
}

.alert::before {
  content: "";
  position: absolute;
  width: 4px;
  height: 100%;
  left: 0;
  top: 0;
}

.alert-success {
  background-color: rgba(16, 185, 129, 0.15);
  color: var(--secondary-color);
}

.alert-success::before {
  background-color: var(--secondary-color);
}

.alert-danger {
  background-color: rgba(239, 68, 68, 0.15);
  color: var(--danger-color);
}

.alert-danger::before {
  background-color: var(--danger-color);
}

/* Form Field Animation */
.mb-3 {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeUp 0.4s ease-out forwards;
}

.mb-3:nth-child(1) {
  animation-delay: 0.1s;
}

.mb-3:nth-child(2) {
  animation-delay: 0.2s;
}

.mb-3:nth-child(3) {
  animation-delay: 0.3s;
}

button[type="submit"] {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeUp 0.4s ease-out 0.4s forwards;
}

/* Input Validation Styles */
.form-control:valid:not(:placeholder-shown) {
  border-color: var(--secondary-color);
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2310b981' viewBox='0 0 16 16'%3E%3Cpath d='M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 16px 16px;
  padding-right: 2.5rem;
}

.form-control:invalid:not(:placeholder-shown) {
  border-color: var(--danger-color);
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23ef4444' viewBox='0 0 16 16'%3E%3Cpath d='M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z'/%3E%3Cpath d='M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 16px 16px;
  padding-right: 2.5rem;
}

/* Field Focus Animation */
.form-control:focus {
  animation: pulse 1.5s infinite;
}

/* Animations */
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes pulse {
  0% {
    box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4);
  }
  70% {
    box-shadow: 0 0 0 5px rgba(59, 130, 246, 0);
  }
  100% {
    box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
  }
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
  .bank-card {
    margin: 1rem;
    padding: 1.5rem;
  }
  
  .bank-card h4 {
    font-size: 1.25rem;
  }
  
  .info-text {
    padding: 0.75rem;
  }
  
  .form-control, .btn {
    font-size: 0.9rem;
    padding: 0.6rem 0.75rem;
  }
}

/* Accessibility Enhancements */
.form-control::placeholder {
  color: var(--text-light);
  opacity: 0.7;
}

/* Focus visible for keyboard navigation */
.form-control:focus-visible, .btn:focus-visible {
  outline: 2px solid var(--primary-color);
  outline-offset: 2px;
}

/* Ensure adequate color contrast */
.form-label, .info-text strong {
  color: var(--text-dark);
}

/* Adding loading indicator */
.btn-primary.loading {
  position: relative;
  color: transparent;
  pointer-events: none;
}

.btn-primary.loading::after {
  content: "";
  position: absolute;
  width: 20px;
  height: 20px;
  top: calc(50% - 10px);
  left: calc(50% - 10px);
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  border-top-color: white;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
    </style>
</head>
<body>

  <!-- Include the navigation bar -->
  <?php include('nav.php'); ?>
  
<div class="bank-card">
    <h4 class="text-center">Bind Bank Account</h4>

    <div class="info-text">
        <strong>Why do we need this information?</strong>
        <p>Providing your bank details helps us securely process transactions, including deposits and withdrawals. This information is essential to ensure funds are transferred to the correct account and to comply with financial regulations.</p>
    </div>

    <!-- Display success or error message -->
    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success">
            <?php echo $successMessage; ?>
        </div>
    <?php elseif (!empty($errorMessage)): ?>
        <div class="alert alert-danger">
            <?php echo $errorMessage; ?>
        </div>
    <?php endif; ?>

    <!-- Bank Binding Form -->
    <form action="binding_bank.php" method="POST" onsubmit="return validateForm();">
        <div class="mb-3">
            <label for="bank_name" class="form-label">Bank Name</label>
            <select name="bank_name" id="bank_name" class="form-control" required>
                <option value="">Select Bank</option>
                <option value="MTN Mobile Money" <?= (isset($bankName) && $bankName == 'MTN Mobile Money') ? 'selected' : ''; ?>>MTN Mobile Money</option>
                <option value="Airtel Money" <?= (isset($bankName) && $bankName == 'Airtel Money') ? 'selected' : ''; ?>>Airtel Money</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="account_number" class="form-label">Account Number</label>
            <input type="text" name="account_number" id="account_number" minlength="10" class="form-control" required value="<?= isset($accountNumber) ? htmlspecialchars($accountNumber) : ''; ?>">
        </div>

        <div class="mb-3">
            <label for="account_holder" class="form-label">Account Holder Name</label>
            <input type="text" name="account_holder" id="account_holder" class="form-control" required value="<?= isset($accountHolder) ? htmlspecialchars($accountHolder) : ''; ?>">
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    function validateForm() {
        const accountNumber = document.getElementById('account_number').value;
        const accountHolder = document.getElementById('account_holder').value;

        if (!/^[0-9]{10,}$/.test(accountNumber)) {
            alert('Account number must be at least 10 digits.');
            return false;
        }

        if (!/^[a-zA-Z\s]+$/.test(accountHolder)) {
            alert('Account holder name can only contain letters and spaces.');
            return false;
        }

        return true;
    }
</script>
</body>
</html>
