<?php
session_start();
if ($_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}
date_default_timezone_set("Africa/Kigali"); 
// Database connection
require_once('../includes/db.php');
include '../includes/function.php';

// Minimum deposit amount
$min_deposit = 3000;
$max_deposit = 300000;

// Initialize variables
$selected_agent = null;

// Handle the recharge form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = floatval($_POST['amount']);
    $client_id = $_SESSION['user_id'];
    $agent_id = intval($_POST['agent']);  // Selected agent

    // Validate the amount
    if ($amount < $min_deposit || $amount > $max_deposit) {
        echo "<script>alert('The minimum deposit amount is 3,000 RWF AND maximum deposit amount is 300,000 RWF. Please enter a valid amount.');</script>";
    } elseif ($amount > 0) {
        // Insert recharge record in the recharges table with status 'pending'
        $insert_recharge_query = "INSERT INTO recharges (client_id, agent_id, amount, status) VALUES (?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($conn, $insert_recharge_query);
        mysqli_stmt_bind_param($stmt, "iid", $client_id, $agent_id, $amount);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

// Apply referral bonus
// applyReferralBonus($client_id, $amount, $conn);

        // Simulate notification to agent (you could send an actual email or SMS here)
        echo "<script>alert('Recharge request successful! Copy that number and send money to that number.');</script>";

        // Fetch selected agent's information
        $agent_query = "SELECT phone_number, CONCAT(fname, ' ', lname) AS name FROM users WHERE id = ?";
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
        echo "<script>alert('Invalid amount. Please enter a positive number.');</script>";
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
$random_agent_query = "SELECT id, phone_number, CONCAT(fname, ' ', lname) AS name FROM users WHERE role = 'agent' ORDER BY RAND() LIMIT 1";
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
    <title>Recharge Account</title>

    <!-- Bootstrap CSS (CDN via jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for icons (CDN via jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: #003f3c;
        }
       
    </style>
</head>
<body>
    <div class="container mt-5 mb-5 bg-light" style="padding-bottom: 60px;">
        <h2>Recharge Your Account</h2>
        <p>Your current balance: RWF <strong> <?php echo htmlspecialchars($current_balance); ?></strong></p>
        <p><strong>Note:</strong> The minimum deposit amount is 3,000 RWF. Any deposit less than this amount will not be processed.</p>
        
        <form action="" method="POST">
            <div class="mb-3">
                <label for="amount" class="form-label">Recharge Amount (RWF)</label>
                <input type="number" class="form-control" id="amount" name="amount" required min="<?php echo $min_deposit; ?>" step="0.01">
            </div>

            <div class="mb-3">
                <label for="agent" class="form-label">Selected Agent:</label>
                <div class="d-flex align-items-center">
                    <p class="m-0 me-2"><strong><?php echo htmlspecialchars($random_agent['name']); ?></strong> - <span id="selected-agent-phone"><?php echo htmlspecialchars($random_agent['phone']); ?></span></p>
                    <input type="hidden" name="agent" value="<?php echo htmlspecialchars($random_agent['id']); ?>">
                    <button class="btn btn-outline-secondary copy-phone" data-phone="<?php echo htmlspecialchars($random_agent['phone']); ?>"><i class="fas fa-copy"></i></button>
                </div>
            </div>
            <div class="mb-3">
                <label for="agent" class="form-label">You can use this ways:</label>
                <div class="d-flex align-items-center">
                <a href="tel:*182*1*1*<?php echo htmlspecialchars($random_agent['phone']); ?>#">
                                <div class="icon"><i class="bx bx-phone"></i></div>
                                <p><strong>*182*1*1*<?php echo htmlspecialchars($random_agent['phone']);?>#</strong></p>
                            </a>
                    
                </div>
            </div>


            <button type="submit" class="btn btn-success">Recharge</button>
        </form>

        <hr>

        <?php if ($selected_agent): ?>
            <h4>Recharge Request Successful:</h4>
            <p>Send money to <strong><?php echo htmlspecialchars($selected_agent['name']); ?></strong> at <span id="selected-agent-phone"><?php echo htmlspecialchars($selected_agent['phone']); ?></span></p>
            <button class="btn btn-outline-secondary copy-phone" data-phone="<?php echo htmlspecialchars($selected_agent['phone']); ?>">Copy</button>
        <?php endif; ?>
        
        <!-- <h4>Random Agent:</h4>
        <p><strong><?php echo htmlspecialchars($random_agent['name']); ?></strong> - <span id="random-agent-phone"><?php echo htmlspecialchars($random_agent['phone']); ?></span></p>
        <button class="btn btn-outline-secondary copy-phone" data-phone="<?php echo htmlspecialchars($random_agent['phone']); ?>">Copy</button> -->
    </div>

    <!-- Fixed Bottom Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-bottom">
        <div class="container-fluid">
            <div class="row w-100 text-center">
                <div class="col-3">
                    <a href="client_dashboard.php" class="btn btn-lg w-100">
                        <i class="fas fa-box"></i>
                        <span class="d-none d-lg-inline"> Products</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="purchased.php" class="btn btn-lg w-100">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="d-none d-lg-inline"> Purchased</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="invite.php" class="btn btn-lg w-100">
                        <i class="fas fa-user-friends"></i>
                        <span class="d-none d-lg-inline"> Invite Friend</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="account.php" class="btn btn-lg w-100">
                        <i class="fas fa-user-circle"></i>
                        <span class="d-none d-lg-inline"> My Account</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS Bundle (CDN via jsDelivr) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.copy-phone').click(function() {
                const phoneNumber = $(this).data('phone');
                navigator.clipboard.writeText(phoneNumber).then(() => {
                    alert('Phone number copied: ' + phoneNumber);
                }).catch(err => {
                    console.error('Could not copy text: ', err);
                });
            });
             // Display current time in Kigali
            function updateKigaliTime() {
                const options = { timeZone: 'Africa/Kigali', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                const formatter = new Intl.DateTimeFormat('en-US', options);
                document.getElementById('kigali-time').textContent = formatter.format(new Date());
            }
            setInterval(updateKigaliTime, 1000); // Update every second
        });
    </script>
</body>
</html>
