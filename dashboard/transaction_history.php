<?php
session_start();

// Check if the user is logged in and has the 'client' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: ../index.php"); // Redirect to login page if not logged in or not a client
    exit();
}

// Include your database connection
include('../includes/db_connection.php');

$user_id = $_SESSION['user_id'];

// Fetch user information for display
$user_sql = "SELECT balance, first_name, last_name FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();

// Fetch transaction history for the logged-in user
$sql = "SELECT transaction_type, amount, transaction_date, status
        FROM transactions 
        WHERE user_id = ? 
        ORDER BY transaction_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Count different transaction types
$deposit_count = 0;
$withdrawal_count = 0;
$bonus_count = 0;
$total_transactions = 0;

$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
    $total_transactions++;
    
    if (strtolower($row['transaction_type']) == 'deposit') {
        $deposit_count++;
    } else if (strtolower($row['transaction_type']) == 'withdrawal') {
        $withdrawal_count++;
    } else if (strtolower($row['transaction_type']) == 'bonus') {
        $bonus_count++;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - DeltaOneInvestment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: #333;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        
        .page-container {
            padding-top: 80px;
            padding-bottom: 30px;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            flex: 1;
        }
        
        .dashboard-header {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .user-welcome {
            color: #1e3c72;
        }
        
        .balance-display {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        
        .balance-display h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 400;
        }
        
        .balance-display h2 {
            margin: 5px 0 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }
        
        .stat-card.deposit i {
            color: #28a745;
        }
        
        .stat-card.withdrawal i {
            color: #dc3545;
        }
        
        .stat-card.bonus i {
            color: #ffc107;
        }
        
        .stat-card.total i {
            color: #6a11cb;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 5px 0;
            color: #333;
        }
        
        .stat-card p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .main-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .section-title {
            color: #1e3c72;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background: linear-gradient(135deg, #2575fc, #1e3c72);
            color: #fff;
            font-weight: 500;
            text-align: center;
            padding: 15px;
            white-space: nowrap;
        }
        
        .table td {
            text-align: center;
            color: #333;
            padding: 15px;
            vertical-align: middle;
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(37, 117, 252, 0.05);
        }
        
        .table-striped tbody tr:hover {
            background-color: rgba(37, 117, 252, 0.1);
        }
        
        .transaction-badge {
            padding: 8px 12px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.85rem;
            white-space: nowrap;
        }
        
        .deposit-badge {
            background-color: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }
        
        .withdrawal-badge {
            background-color: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }
        
        .bonus-badge {
            background-color: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }
        
        .other-badge {
            background-color: rgba(108, 117, 125, 0.15);
            color: #6c757d;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.75rem;
            white-space: nowrap;
        }
        
        .status-pending {
            background-color: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }
        
        .status-completed {
            background-color: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }
        
        .status-failed {
            background-color: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }
        
        .amount-positive {
            color: #28a745;
            font-weight: 600;
        }
        
        .amount-negative {
            color: #dc3545;
            font-weight: 600;
        }
        
        .no-transactions {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            padding: 50px 20px;
            background-color: rgba(37, 117, 252, 0.05);
            border-radius: 10px;
        }
        
        .no-transactions i {
            font-size: 3rem;
            color: #1e3c72;
            margin-bottom: 15px;
            display: block;
        }
        
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #2575fc, #1e3c72);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
        }
        
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            color: white;
        }
        
        footer {
            background-color: rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
        }
        
        @media (max-width: 768px) {
            .page-container {
                padding: 70px 15px 20px;
            }
            
            .dashboard-header {
                padding: 20px;
                text-align: center;
                justify-content: center;
            }
            
            .user-welcome {
                margin-bottom: 15px;
                width: 100%;
                text-align: center;
            }
            
            .balance-display {
                width: 100%;
            }
            
            .main-container {
                padding: 20px 15px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include('nav.php'); ?>

    <!-- Main Content -->
    <div class="page-container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="user-welcome">
                <h2>Transaction History</h2>
                <p>Hello, <?php echo $user_data['first_name'] . ' ' . $user_data['last_name']; ?></p>
            </div>
            <div class="balance-display">
                <h4>Your Balance</h4>
                <h2><?php echo number_format($user_data['balance'], 2); ?> RWF</h2>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card deposit">
                <i class="fas fa-arrow-circle-down"></i>
                <h3><?php echo $deposit_count; ?></h3>
                <p>Deposits</p>
            </div>
            <div class="stat-card withdrawal">
                <i class="fas fa-arrow-circle-up"></i>
                <h3><?php echo $withdrawal_count; ?></h3>
                <p>Withdrawals</p>
            </div>
            <div class="stat-card bonus">
                <i class="fas fa-gift"></i>
                <h3><?php echo $bonus_count; ?></h3>
                <p>Bonuses</p>
            </div>
            <div class="stat-card total">
                <i class="fas fa-exchange-alt"></i>
                <h3><?php echo $total_transactions; ?></h3>
                <p>Total Transactions</p>
            </div>
        </div>
        
        <!-- Transaction History Table -->
        <div class="main-container">
            <h3 class="section-title"><i class="fas fa-history"></i> Your Transaction History</h3>
            
            <?php if (!empty($transactions)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Transaction Type</th>
                                <th>Amount (RWF)</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td>
                                        <?php 
                                        $type = strtolower($transaction['transaction_type']);
                                        $badge_class = 'other-badge';
                                        $icon = 'fas fa-exchange-alt';
                                        
                                        if ($type == 'deposit') {
                                            $badge_class = 'deposit-badge';
                                            $icon = 'fas fa-arrow-circle-down';
                                        } else if ($type == 'withdrawal') {
                                            $badge_class = 'withdrawal-badge';
                                            $icon = 'fas fa-arrow-circle-up';
                                        } else if ($type == 'bonus') {
                                            $badge_class = 'bonus-badge';
                                            $icon = 'fas fa-gift';
                                        }
                                        ?>
                                        <span class="transaction-badge <?php echo $badge_class; ?>">
                                            <i class="<?php echo $icon; ?> me-1"></i>
                                            <?php echo ucfirst($transaction['transaction_type']); ?>
                                        </span>
                                    </td>
                                    <td class="<?php echo ($type == 'deposit' || $type == 'bonus') ? 'amount-positive' : 'amount-negative'; ?>">
                                        <?php echo ($type == 'deposit' || $type == 'bonus') ? '+' : '-'; ?>
                                        <?php echo number_format($transaction['amount'], 2); ?>
                                    </td>
                                    <td>
                                        <i class="far fa-calendar-alt me-1"></i>
                                        <?php echo date("M d, Y", strtotime($transaction['transaction_date'])); ?>
                                        <br>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            <?php echo date("h:i A", strtotime($transaction['transaction_date'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php 
                                        $status = isset($transaction['status']) ? strtolower($transaction['status']) : 'completed';
                                        $status_class = 'status-completed';
                                        
                                        if ($status == 'pending') {
                                            $status_class = 'status-pending';
                                        } else if ($status == 'failed') {
                                            $status_class = 'status-failed';
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo ucfirst($status); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-transactions">
                    <i class="fas fa-receipt"></i>
                    <p>No transactions found in your account history.</p>
                    <p class="text-muted">Your transaction history will appear here once you make a deposit or receive a payment.</p>
                    <a href="recharge.php" class="back-button">
                        <i class="fas fa-wallet me-2"></i>Make a Deposit
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="text-center mt-4">
                <a href="client_dashboard.php" class="back-button">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>