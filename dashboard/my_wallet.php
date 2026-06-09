<?php
session_start();

// Ensure the user is logged in as a client
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

date_default_timezone_set("Africa/Kigali");

// Database connection
require_once('../includes/db_connection.php');
include '../includes/function.php';

// Fetch current balance
$current_balance_query = "SELECT balance FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $current_balance_query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $current_balance);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Fetch transaction history with additional details
$transaction_history_query = "SELECT id, transaction_type, amount, status, transaction_date, 
                             user_id FROM transactions WHERE user_id = ? 
                             ORDER BY transaction_date DESC LIMIT 50";
$stmt = mysqli_prepare($conn, $transaction_history_query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Store transaction history in an array
$transactions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $transactions[] = $row;
}
mysqli_stmt_close($stmt);

// Count total transactions for this user
$count_query = "SELECT COUNT(*) as total FROM transactions WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $count_query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total_transactions = mysqli_fetch_assoc($result)['total'];
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wallet | King Investment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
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
            background: linear-gradient(135deg, #1a237e, #283593);
            color: #fff;
            border-radius: 10px 10px 0 0;
            padding: 15px;
        }

        .card-body {
            padding: 20px;
        }

        .badge {
            font-size: 0.9rem;
            padding: 8px 12px;
            border-radius: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1a237e, #283593);
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: transform 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #283593, #1a237e);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #455a64;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: transform 0.3s;
        }

        .btn-secondary:hover {
            background: #37474f;
            transform: translateY(-2px);
        }

        .transaction-list .card {
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .transaction-list .card-body {
            padding: 15px;
        }

        .transaction-list .card-title {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .transaction-list .card-text {
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .deposit {
            color: #2e7d32;
        }
        
        .withdrawal {
            color: #c62828;
        }
        
        .transaction-filter {
            margin-bottom: 20px;
        }
        
        .balance-card {
            background: linear-gradient(135deg, #1a237e, #283593);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .balance-amount {
            font-size: 2rem;
            font-weight: bold;
        }
        
        .status-pending {
            background-color: #ff9800;
        }
        
        .status-completed {
            background-color: #4caf50;
        }
        
        .status-failed {
            background-color: #f44336;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include('nav.php'); ?>

    <div class="container">
        <h2 class="text-center mb-4">King Investment Wallet</h2>
        
        <!-- Balance Card -->
        <div class="balance-card text-center">
            <div class="mb-2">Your Current Balance</div>
            <div class="balance-amount"><?php echo number_format($current_balance, 2); ?> RWF</div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6 text-center mb-3 mb-md-0">
                <a href="recharge.php" class="btn btn-primary btn-lg w-75">
                    <i class="fas fa-plus-circle me-2"></i> Recharge Account
                </a>
            </div>
            <div class="col-md-6 text-center">
                <a href="withdrawal.php" class="btn btn-secondary btn-lg w-75">
                    <i class="fas fa-money-bill-wave me-2"></i> Withdraw Funds
                </a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Transaction History</h5>
                    <span class="badge bg-secondary"><?php echo $total_transactions; ?> Transactions</span>
                </div>
            </div>
            <div class="card-body">
                <!-- Transaction Filter -->
                <div class="transaction-filter">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <select id="typeFilter" class="form-select">
                                <option value="all">All Transaction Types</option>
                                <option value="deposit">Deposits Only</option>
                                <option value="withdrawal">Withdrawals Only</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" id="searchTransactions" class="form-control" placeholder="Search transactions...">
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($transactions)): ?>
                    <div class="transaction-list">
                        <?php foreach ($transactions as $transaction): ?>
                            <div class="card transaction-item" data-type="<?php echo $transaction['transaction_type']; ?>">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6 class="card-title">
                                                <?php if ($transaction['transaction_type'] == 'deposit'): ?>
                                                    <i class="fas fa-arrow-circle-down deposit me-2"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-arrow-circle-up withdrawal me-2"></i>
                                                <?php endif; ?>
                                                <span class="badge <?php echo $transaction['transaction_type'] == 'deposit' ? 'bg-success' : 'bg-primary'; ?>">
                                                    <?php echo ucfirst($transaction['transaction_type']); ?>
                                                </span>
                                                <span class="badge <?php 
                                                    if ($transaction['status'] == 'pending') echo 'status-pending';
                                                    elseif ($transaction['status'] == 'completed') echo 'status-completed';
                                                    else echo 'status-failed';
                                                ?>">
                                                    <?php echo ucfirst($transaction['status']); ?>
                                                </span>
                                            </h6>
                                            <p class="card-text mb-1">
                                                <strong>Amount:</strong> 
                                                <span class="<?php echo $transaction['transaction_type'] == 'deposit' ? 'deposit' : 'withdrawal'; ?>">
                                                    <?php echo $transaction['transaction_type'] == 'deposit' ? '+' : '-'; ?> 
                                                    <?php echo number_format($transaction['amount'], 2); ?> RWF
                                                </span>
                                            </p>
                                            <p class="card-text mb-1"><strong>Ref:</strong> <?php echo $transaction['user_id'] ?? 'N/A'; ?></p>
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            <p class="card-text mb-1"><strong>Date:</strong> <?php echo date("d M Y", strtotime($transaction['transaction_date'])); ?></p>
                                            <p class="card-text"><strong>Time:</strong> <?php echo date("H:i", strtotime($transaction['transaction_date'])); ?></p>
                                            <a href="transaction_details.php?id=<?php echo $transaction['id']; ?>" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-eye"></i> Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($total_transactions > 50): ?>
                        <div class="text-center mt-3">
                            <a href="all_transactions.php" class="btn btn-outline-primary">View All Transactions</a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No transactions found. Start by recharging your account.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript for filtering -->
    <script>
        $(document).ready(function() {
            // Type filter
            $("#typeFilter").change(function() {
                var selectedType = $(this).val();
                
                if (selectedType === "all") {
                    $(".transaction-item").show();
                } else {
                    $(".transaction-item").hide();
                    $(".transaction-item[data-type='" + selectedType + "']").show();
                }
            });
            
            // Search functionality
            $("#searchTransactions").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $(".transaction-item").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>
</html>