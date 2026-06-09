<?php
session_start();

// Check if the user is logged in and has a 'client' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

// Get the logged-in user's ID
$clientId = $_SESSION['user_id'];

include '../includes/db.php';

// Query to fetch the transaction history for the logged-in client
$sql = "SELECT transaction_type, amount, date FROM transactions WHERE client_id = ? ORDER BY date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $clientId);
$stmt->execute();
$result = $stmt->get_result();

$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        
        body {
            background-color: #003f3c;
           margin-bottom: 60px;
        }
        .container {
            margin-top: 50px;
        }
        .transaction-table {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .fixed-bottom-nav {
            background-color: #f8f9fa;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center text-light mb-4">Transaction History</h2>

    <div class="transaction-table">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Amount (RWF)</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($transactions) > 0): ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transaction['transaction_type']); ?></td>
                            <td><?php echo number_format($transaction['amount'], 2); ?></td>
                            <td><?php echo date("d-m-Y H:i:s", strtotime($transaction['date'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">No transactions found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Navigation Bar -->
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
