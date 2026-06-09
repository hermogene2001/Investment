<?php
session_start();
if ($_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit;
}

// Database connection
require_once('../../includes/db.php');

// Get the agent's ID
$agent_id = $_SESSION['user_id'];

// Fetch referrals associated with the agent
$referral_query = "SELECT id, phone_number, balance FROM users WHERE referral_code = (SELECT referral_code FROM users WHERE id = '$agent_id')";
$referral_result = mysqli_query($conn, $referral_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Referrals</title>
    <link rel="stylesheet" href="../../assets/bootstrap.min.css">
    <style>
        body {
            background-color: #f7f7fc; /* Light background */
            color: #343a40; /* Dark text */
        }
        .container {
            margin-top: 20px;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .button-group {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>My Referrals</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Phone Number</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($referral = mysqli_fetch_assoc($referral_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($referral['id']); ?></td>
                        <td><?php echo htmlspecialchars($referral['phone_number']); ?></td>
                        <td><?php echo number_format($referral['balance'], 2); ?> RWF</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <!-- Buttons aligned to the right -->
        <div class="button-group mt-3">
            <a href="../agent_dashboard.php" class="btn btn-success">Back to Dashboard</a>
            <a href="../../actions/logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>
