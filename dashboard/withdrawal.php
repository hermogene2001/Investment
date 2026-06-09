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

// Check if current time is within allowed withdrawal hours (7am - 12am)
$currentHour = (int)date('H');
if ($currentHour < 6) {
    $errorMessage = "Withdrawals are only allowed between 7:00 AM and 12:00 AM.";
}

// Get the user's current balance
$sql = "SELECT balance FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($current_balance);
$stmt->fetch();
$stmt->close();

// Check if the user has bank details
$sql = "SELECT id FROM user_banks WHERE user_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    header("Location: binding_bank.php");
    exit;
}
$stmt->close();

// Check the last withdrawal date
$sql = "SELECT MAX(date) FROM withdrawals WHERE client_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($lastWithdrawal);
$stmt->fetch();
$stmt->close();

if ($lastWithdrawal) {
    $lastDate = date('Y-m-d', strtotime($lastWithdrawal));
    if ($lastDate === date('Y-m-d')) {
        $errorMessage = "You can only withdraw once per day.";
    }
}

// Handle withdrawal form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errorMessage)) {
    $amount = trim($_POST['amount']);
    $source = $_POST['source']; // 'compound' or 'main'

    // Calculate the 8% fee
    $fee = $amount * 0.08;
    $netAmount = $amount - $fee;

    // Validate withdrawal amount
    if (!is_numeric($amount) || $amount < 3000 || $amount > 3000000) {
        $errorMessage = "The withdrawal amount must be between 3,000 and 3,000,000.";
    } else {
        $conn->begin_transaction();
        try {
            if ($source === 'compound') {
                // Check if user has sufficient compound balance
                $sql = "SELECT id, withdrawable_amount FROM compound_investments 
                        WHERE client_id = ? AND status = 'completed' ORDER BY withdrawable_amount DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows === 0) {
                    throw new Exception("No completed compound investments found.");
                }

                $stmt->bind_result($compoundInvestmentId, $compoundBalance);
                $stmt->fetch();

                if ($compoundBalance < $amount) {
                    throw new Exception("Insufficient compound balance for this withdrawal.");
                }

                // Deduct balance
                $newBalance = $compoundBalance - $amount;
                $sql = "UPDATE compound_investments SET withdrawable_amount = ? WHERE id = ?";
                $updateStmt = $conn->prepare($sql);
                $updateStmt->bind_param("di", $newBalance, $compoundInvestmentId);
                if (!$updateStmt->execute()) {
                    throw new Exception("Failed to update compound balance.");
                }

            } elseif ($source === 'main') {
                if ($current_balance < $amount) {
                    throw new Exception("Insufficient main account balance for this withdrawal.");
                }

                // Deduct from main balance
                $newBalance = $current_balance - $amount;
                $sql = "UPDATE users SET balance = ? WHERE id = ?";
                $updateStmt = $conn->prepare($sql);
                $updateStmt->bind_param("di", $newBalance, $userId);
                if (!$updateStmt->execute()) {
                    throw new Exception("Failed to update main account balance.");
                }
            } else {
                throw new Exception("Invalid withdrawal source.");
            }

            // Select a random agent
            $sql = "SELECT id FROM users WHERE role = 'agent' ORDER BY RAND() LIMIT 1";
            $agentStmt = $conn->prepare($sql);
            $agentStmt->execute();
            $agentStmt->bind_result($agentId);
            $agentStmt->fetch();
            $agentStmt->close();

            if (!$agentId) {
                throw new Exception("No available agents to assign this withdrawal.");
            }

            // Record the withdrawal with assigned agent and include fee information
            $sql = "INSERT INTO withdrawals (client_id, amount, fee, net_amount, date, source, agent_id) 
                   VALUES (?, ?, ?, ?, NOW(), ?, ?)";
            $withdrawStmt = $conn->prepare($sql);
            $withdrawStmt->bind_param("iddssi", $userId, $amount, $fee, $netAmount, $source, $agentId);
            if (!$withdrawStmt->execute()) {
                throw new Exception("Failed to insert withdrawal record.");
            }

            $conn->commit();
            $successMessage = "Withdrawal of $amount RWF successfully processed! After an 8% fee of $fee RWF, you will receive $netAmount RWF. Assigned Agent ID: $agentId.";
        } catch (Exception $e) {
            $conn->rollback();
            $errorMessage = $e->getMessage();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdraw Funds | Light Up Investment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
            padding-top: 70px; /* Adjust for fixed navbar */
        }

        .container {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            margin-bottom: 80px; /* Adjust for footer */
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            border-radius: 10px 10px 0 0;
            padding: 15px;
        }

        .card-body {
            padding: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: transform 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2a5298, #1e3c72);
            transform: translateY(-2px);
        }

        .info-text {
            font-size: 0.9rem;
            color: #555;
        }

        .form-control::placeholder {
            color: #888;
        }
        
        .fee-calculator {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include('nav.php'); ?>

    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <h4>Withdraw Funds</h4>
            </div>
            <div class="card-body">
                <h5 class="text-primary">Balance: <b><?php echo number_format($current_balance, 2); ?> RWF</b></h5>
                <p class="info-text">
                    Use this form to request a withdrawal of funds from your account. Please ensure your withdrawal amount is between <strong>3,000</strong> and <strong>3,000,000</strong>. You can only make one withdrawal per day.
                </p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Withdrawal hours: <strong>7:00 AM - 12:00 AM</strong> | Withdrawal fee: <strong>8%</strong> of withdrawal amount
                </div>

                <!-- Fee calculator -->
                <div class="fee-calculator">
                    <h6><i class="fas fa-calculator"></i> Fee Calculator</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Amount:</label>
                            <input type="number" id="calc-amount" class="form-control form-control-sm" placeholder="Enter amount">
                        </div>
                        <div class="col-md-4">
                            <label>Fee (8%):</label>
                            <input type="text" id="calc-fee" class="form-control form-control-sm" readonly>
                        </div>
                        <div class="col-md-4">
                            <label>You Receive:</label>
                            <input type="text" id="calc-net" class="form-control form-control-sm" readonly>
                        </div>
                    </div>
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

                <!-- Withdrawal Form -->
                <form action="withdrawal.php" method="POST" id="withdrawal-form">
                    <div class="mb-3">
                        <label for="amount" class="form-label">Withdrawal Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control" required placeholder="Enter Amount (in RWF)" min="3000" max="3000000">
                        <small class="form-text text-muted">Minimum: 3,000 | Maximum: 3,000,000</small>
                    </div>

                    <div class="mb-3">
                        <label for="source" class="form-label">Withdrawal Source</label>
                        <select name="source" id="source" class="form-control" required>
                            <option value="compound">Compound Investment</option>
                            <option value="main">Main Account</option>
                        </select>
                        <small class="form-text text-muted">Choose whether to withdraw from your Compound Investment or Main Account.</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="submit-btn">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Prevent multiple form submissions
            $('#withdrawal-form').on('submit', function() {
                $('#submit-btn').attr('disabled', true).text('Processing...');
            });
            
            // Fee calculator
            $('#calc-amount').on('input', function() {
                var amount = parseFloat($(this).val()) || 0;
                var fee = amount * 0.08;
                var net = amount - fee;
                
                $('#calc-fee').val(fee.toFixed(2) + ' RWF');
                $('#calc-net').val(net.toFixed(2) + ' RWF');
            });
        });
    </script>
</body>
</html>