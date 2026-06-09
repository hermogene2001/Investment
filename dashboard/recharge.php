<?php
session_start();

// Ensure the user is logged in as a client
if ($_SESSION['role'] !== 'client') {
    header("Location: ../index.php");
    exit;
}

date_default_timezone_set("Africa/Kigali"); 

// Database connection
require_once('../includes/db_connection.php');
include '../includes/function.php';

// Minimum deposit amount
$min_deposit = 3000;
$max_deposit = 3000000;

// Initialize variables
$selected_agent = null;
$success_message = null;
$error_message = null;

// Handle the recharge form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = floatval($_POST['amount']);
    $client_id = $_SESSION['user_id'];
    $agent_id = intval($_POST['agent']);  // Selected agent

    // Validate the amount
    if ($amount < $min_deposit || $amount > $max_deposit) {
        $error_message = "The minimum deposit amount is 3,000 RWF and the maximum deposit amount is 3000,000 RWF. Please enter a valid amount.";
    } elseif ($amount > 0) {
        // Insert recharge record in the recharges table with status 'pending'
        $insert_recharge_query = "INSERT INTO recharges (client_id, agent_id, amount, status) VALUES (?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($conn, $insert_recharge_query);
        mysqli_stmt_bind_param($stmt, "iid", $client_id, $agent_id, $amount);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Simulate notification to agent (you could send an actual email or SMS here)
        $success_message = 'Recharge request successful! Copy that number and send money to that number.';

        // Fetch selected agent's information
        $agent_query = "SELECT phone_number, CONCAT(first_name, ' ', last_name) AS name FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $agent_query);
        mysqli_stmt_bind_param($stmt, "i", $agent_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $selected_agent_phone, $selected_agent_name);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $selected_agent = [
            'name' => $selected_agent_name,
            'phone' => $selected_agent_phone
        ];
    } else {
        $error_message = "Invalid amount. Please enter a positive number.";
    }
}

// Fetch the current balance
$current_balance_query = "SELECT balance FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $current_balance_query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $current_balance);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Fetch a random agent (single random agent)
$random_agent_query = "SELECT id, phone_number, CONCAT(first_name, ' ', last_name) AS name FROM users WHERE role = 'agent' ORDER BY RAND() LIMIT 1";
$stmt = mysqli_prepare($conn, $random_agent_query);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $random_agent_id, $random_agent_phone, $random_agent_name);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$random_agent = [
    'id' => $random_agent_id,
    'phone' => $random_agent_phone,
    'name' => $random_agent_name
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recharge - Light Up Investment</title>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        /* Enhanced styles for the recharge page */

/* Main container styling */
.container.bg-light {
    padding-bottom: 3rem;
    border-radius: 8px;
}

/* Card styling */
.card {
    border: none;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
    margin-bottom: 2rem;
}

.card-header {
    padding: 1.5rem;
    background: linear-gradient(135deg,rgb(45, 253, 13),rgb(10, 202, 48)) !important;
}

.card-header h4 {
    font-weight: 600;
    letter-spacing: 0.5px;
}

.card-header h5 {
    opacity: 0.9;
    margin-top: 0.5rem;
}

.card-body {
    padding: 2rem;
}

/* Form styling */
.form-control {
    padding: 0.8rem;
    border-radius: 8px;
    border: 1px solid #ced4da;
    transition: all 0.3s ease;
}

.form-control:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.2);
    border-color: #0d6efd;
}

label {
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: #495057;
}

/* Button styling */
.btn-primary {
    padding: 0.8rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0a58ca, #084298);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.btn-secondary {
    padding: 0.8rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.copy-btn {
    padding: 0.4rem 1rem;
    border-radius: 5px;
    margin-top: 0.5rem;
    transition: all 0.3s ease;
}

.copy-btn:hover {
    background-color: #0dcaf0;
    color: white;
}

/* Alert styling */
.alert {
    border-radius: 8px;
    padding: 1.2rem;
    margin-bottom: 1.5rem;
    border-left: 4px solid;
}

.alert-success {
    background-color: #d1e7dd;
    border-left-color: #198754;
    color: #0f5132;
}

.alert-danger {
    background-color: #f8d7da;
    border-left-color: #dc3545;
    color: #842029;
}

.alert-info {
    background-color: #cff4fc;
    border-left-color: #0dcaf0;
    color: #055160;
}

.alert h5 {
    margin-bottom: 0.8rem;
    font-weight: 600;
}

/* Information sections */
h5 {
    color: #0d6efd;
    margin-top: 1.5rem;
    margin-bottom: 0.8rem;
    font-weight: 600;
}

p {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 1.2rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    
    .container.bg-light {
        padding-left: 1rem;
        padding-right: 1rem;
    }
}

/* Animation for success message */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.alert-success {
    animation: fadeIn 0.5s ease-in-out;
}

/* Agent info highlight */
#phoneNumber {
    font-weight: bold;
    color: #0a58ca;
    background-color: rgba(13, 110, 253, 0.1);
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
}
    </style>
</head>
<body>
    <!-- Navbar -->
    <?php include('nav.php'); ?>

    <!-- Recharge Section -->
    <div class="container bg-light mt-5 pt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Recharge Your Account</h4>
                <h5 class="mb-0">Balance: <b><?php echo number_format($current_balance, 2); ?> RWF</b></h5>
            </div>
            <div class="card-body">
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <h5>Why do you need to recharge?</h5>
                <p>Recharging your account is necessary to maintain your active investment status. The recharge amount will be used for your investment in our program, where you earn daily profits based on the amount you invest. Once the payment is processed, you can start earning immediately!</p>

                <h5>How does it work?</h5>
                <p>After you make a deposit, we process the transaction and update your account balance. A random agent is assigned to receive your payment, and they will confirm the transaction on our system. The recharge will be marked as "pending" until verified.</p>

                <?php if ($selected_agent): ?>
                    <div class="alert alert-info">
                        <h5>Send your recharge amount to the following agent:</h5>
                        <p><strong>Agent Name:</strong> <?php echo $selected_agent['name']; ?></p>
                        <p><strong>Phone Number:</strong> <span id="phoneNumber"><?php echo $selected_agent['phone']; ?></span></p>
                        <button class="btn btn-outline-info copy-btn" onclick="copyPhoneNumber()">Copy Phone Number</button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group mb-3">
                        <label for="amount">Recharge Amount (RWF):</label>
                        <input type="number" class="form-control" id="amount" name="amount" min="<?php echo $min_deposit; ?>" max="<?php echo $max_deposit; ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="agent">Select an Agent:</label>
                        <input type="text" class="form-control" id="agent" name="agent" required readonly value="<?php echo $random_agent['name']; ?> - <?php echo $random_agent['phone']; ?>">
                        <input type="hidden" name="agent" value="<?php echo $random_agent['id']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Proceed to Recharge</button>
                </form>

                <div class="mt-3 text-center">
                    <a href="client_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyPhoneNumber() {
            var phoneNumber = document.getElementById("phoneNumber").textContent;
            navigator.clipboard.writeText(phoneNumber).then(function() {
                alert("Phone number copied to clipboard!");
            }, function() {
                alert("Failed to copy phone number.");
            });
        }
    </script>
</body>
</html>