<?php
// Include necessary files and logic
include 'agent/files.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
    <script>
        window.onload = function() {
            <?php if (!empty($message)): ?>
                alert("<?php echo addslashes($message); ?>");
            <?php endif; ?>
        };
    </script>
    <style>
        .table-responsive { overflow-x: auto; }
        .table th, .table td { white-space: nowrap; }
        .btn-sm { font-size: 12px; padding: 6px 10px; }
        
        @media (max-width: 768px) {
            .navbar-nav { flex-direction: column; }
            h2 { font-size: 1.5rem; }
            .btn-sm { font-size: 11px; padding: 5px 8px; }
        }

        @media (max-width: 576px) {
            .navbar-brand { font-size: 1.2rem; }
            .btn { width: 100%; margin-bottom: 5px; }
            .btn-sm { font-size: 10px; padding: 4px 6px; }
            .table th, .table td { font-size: 12px; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Agent Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="agent/referrals.php">View Referrals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="agent/settings.php">Settings</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="agent/change_password.php">Change Password</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../actions/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Pending Recharges</h2>
        
        <?php if (!empty($pending_recharges)): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Client Phone</th>
                            <th>Amount (RWF)</th>
                            <th>Request Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_recharges as $recharge): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($recharge['client_phone_number']); ?></td>
                                <td><?php echo htmlspecialchars($recharge['amount']); ?></td>
                                <td><?php echo htmlspecialchars($recharge['request_time']); ?></td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="recharge_id" value="<?php echo $recharge['id']; ?>">
                                        <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No pending recharges at the moment.</p>
        <?php endif; ?>

        <h2>Pending Withdrawal Requests</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client Name</th>
                        <th>Amount (RWF)</th>
                        <th>Date Requested</th>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>Account Holder</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($withdrawals_result as $row): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?></td>
                        <td><?php echo number_format($row['amount']); ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo htmlspecialchars($row['bank_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['account_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['account_holder']); ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="withdrawal_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
