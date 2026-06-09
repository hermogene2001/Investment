<?php
session_start();
include('../includes/db.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

date_default_timezone_set("Africa/Kigali"); // Set timezone to Kigali
$current_time = date('h:i A'); // Format current time
// Fetch user balance with prepared statement
$stmt = $conn->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$balance_result = $result->fetch_assoc();
$balance = $balance_result['balance'];

// Minimum withdrawal amount and allowed withdrawal time range
$min_withdrawal = 3000;
$allowed_withdrawal_time_start = '07:00';
$allowed_withdrawal_time_end = '00:00';
$current_time = date('H:i');

// Process the withdrawal request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $withdraw_amount = (int)$_POST['withdraw_amount'];

    // Check if the requested withdrawal amount is valid
    if ($withdraw_amount < $min_withdrawal) {
        echo "<script>alert('The minimum withdrawal amount is 3,000 RWF.'); window.location.href = 'withdrawal.php';</script>";
        exit;
    }

    // Check if user has bank details
    $bank_check_query = "SELECT * FROM user_banks WHERE user_id = $user_id";
    $bank_check_result = mysqli_query($conn, $bank_check_query);

    if (mysqli_num_rows($bank_check_result) == 0) {
        echo "<script>alert('Please add your bank details before making a withdrawal.'); window.location.href = 'binding_bank.php';</script>";
        exit;
    }

    // Check if the user has enough balance
    if ($balance < $withdraw_amount) {
        echo "<script>alert('Insufficient balance.'); window.location.href = 'withdrawal.php';</script>";
        exit;
    }

    // Check if the withdrawal request is within the allowed time frame (between 7:00 AM and 12:00 AM)
    if (($current_time >= $allowed_withdrawal_time_start && $current_time < '23:59') ||
    ($current_time > '00:00' && $current_time <= $allowed_withdrawal_time_end)) {
        
        // Check if the user has already withdrawn today
        $check_withdrawal_query = "
            SELECT * FROM transactions 
            WHERE client_id = $user_id 
            AND transaction_type = 'withdrawal' 
            AND DATE(date) = CURDATE()
        ";
        $check_withdrawal_result = mysqli_query($conn, $check_withdrawal_query);
        
        if (mysqli_num_rows($check_withdrawal_result) > 0) {
            echo "<script>alert('You have already made a withdrawal today. Please try again tomorrow.'); window.location.href = 'withdrawal.php';</script>";
            exit;
        }

        // Select a random agent
        $agent_query = "SELECT id, phone_number FROM users WHERE role = 'agent' ORDER BY RAND() LIMIT 1";
        $agent_result = mysqli_fetch_assoc(mysqli_query($conn, $agent_query));
        $agent_id = $agent_result['id'];
        $agent_email = $agent_result['phone_number'];

        // Here you can implement your notification logic
        // For example, send an email to the selected agent
        $subject = "Withdrawal Approval Request";
        $message = "User ID: $user_id has requested a withdrawal of $withdraw_amount RWF. Please approve the transaction.";
        mail($agent_email, $subject, $message); // Make sure mail() is properly configured on your server

        // Update the user's balance
        $new_balance = $balance - $withdraw_amount;
        $update_balance_query = "UPDATE users SET balance = $new_balance WHERE id = $user_id";
        if (!mysqli_query($conn, $update_balance_query)) {
            echo "<script>alert('Error updating balance.'); window.location.href = 'withdrawal.php';</script>";
            exit;
        }

        // Log the withdrawal in the transactions table
        $log_withdrawal_query = "
            INSERT INTO transactions (client_id, amount, transaction_type, date) 
            VALUES ($user_id, $withdraw_amount, 'withdrawal', NOW())
        ";
        mysqli_query($conn, $log_withdrawal_query);

        // Insert into withdrawals table
        $withdrawal_query = "
            INSERT INTO withdrawals (client_id, amount, transaction_type, status, date) 
            VALUES ($user_id, $withdraw_amount, 'withdrawal', 'pending', NOW())
        ";
        mysqli_query($conn, $withdrawal_query);

        echo "<script>alert('Withdrawal successful! A notification has been sent to the agent for approval.'); window.location.href = 'withdrawal.php';</script>";
    } else {
        echo "<script>alert('Withdrawals are only allowed between 7:00 AM and 00:00 AM.'); window.location.href = 'withdrawal.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Withdraw Funds</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #003f3c;
        }
        .container {
            background-color: #f8f9fa;
            border-radius: 3px;
        }
        form {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Withdraw Funds</h2>
    <?php include'../includes/Real_Time.php' ?>

        <!-- Information section -->
        <div class="alert alert-info" role="alert">
            <strong>Important Information:</strong> <br>
            - The minimum withdrawal amount is <strong>3,000 RWF</strong>. <br>
            - Withdrawals can only be made between <strong>7:00 AM and 12:00 AM</strong> on Friday. <br>
            - You are only allowed to make <strong>one withdrawal per week</strong>. <br>
            - You are allowed to make <strong>withdrawal 0% fee</strong>. <br>
            - Make sure you have enough balance before attempting a withdrawal.
        </div>

        <h4>Your Current Balance: <strong><?php echo number_format($balance); ?> RWF</strong></h4>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="withdraw_amount" class="form-label">Enter Amount to Withdraw (Min 3,000 RWF):</label>
                <input type="number" name="withdraw_amount" id="withdraw_amount" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Withdraw</button>
            <a href="account.php" class="btn btn-success">Back To Settings</a>
        </form>

        <h3>Your Withdrawal History</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $withdrawals_query = "SELECT * FROM withdrawals WHERE client_id = $user_id ORDER BY date DESC";
                $withdrawals_result = mysqli_query($conn, $withdrawals_query);

                while ($withdrawal = mysqli_fetch_assoc($withdrawals_result)) {
                    echo "<tr>
                        <td>{$withdrawal['id']}</td>
                        <td>{$withdrawal['amount']}</td>
                        <td>{$withdrawal['date']}</td>
                        <td>{$withdrawal['status']}</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS Bundle (CDN via jsDelivr) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
