<?php
session_start();

// Ensure the user is logged in as an agent and the ID is set
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent' || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Database connection
require_once('../../includes/db.php');

// Fetch the agent's current details
$agent_id = $_SESSION['user_id'];
$agent_query = "SELECT fname, lname, phone_number, referral_code FROM users WHERE id = '$agent_id'";
$agent_result = mysqli_query($conn, $agent_query);
$agent = mysqli_fetch_assoc($agent_result);

// Fetch client details (assuming the agent can only modify a specific client)
$client_id = isset($_GET['client_id']) ? $_GET['client_id'] : null;

if ($client_id) {
    $client_query = "SELECT balance, phone_number FROM users WHERE id = '$client_id' AND role = 'client'";
    $client_result = mysqli_query($conn, $client_query);
    $client = mysqli_fetch_assoc($client_result);
}

// Handle form submission for updating agent settings and client balance
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update agent's personal details
    if (isset($_POST['phone_number']) && isset($_POST['fname']) && isset($_POST['lname'])) {
        $new_phone_number = $_POST['phone_number'];
        $new_fname = $_POST['fname'];
        $new_lname = $_POST['lname'];

        // Update the agent's phone number, first name, and last name
        $update_query = "UPDATE users SET phone_number = '$new_phone_number', fname = '$new_fname', lname = '$new_lname' WHERE id = '$agent_id'";
        if (mysqli_query($conn, $update_query)) {
            $success_message = "Settings updated successfully.";
        } else {
            $error_message = "Error updating settings: " . mysqli_error($conn);
        }
    }

    // Update client balance
    if (isset($_POST['client_balance']) && $client_id) {
        $new_balance = $_POST['client_balance'];

        // Update the client's balance
        $update_balance_query = "UPDATE users SET balance = '$new_balance' WHERE id = '$client_id'";
        if (mysqli_query($conn, $update_balance_query)) {
            $success_message = "Client balance updated successfully.";
        } else {
            $error_message = "Error updating client balance: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings</title>
    <link rel="stylesheet" href="../../assets/bootstrap.min.css">
    <style>
        body {
            background-color: #f7f7fc; /* Light background */
            color: #343a40; /* Dark text */
        }
        .container {
            margin-top: 20px;
        }
        .button-group {
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Account Settings</h2>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php elseif (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Form to update agent's personal details -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="fname">First Name</label>
                <input type="text" class="form-control" id="fname" name="fname" value="<?php echo htmlspecialchars($agent['fname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="lname">Last Name</label>
                <input type="text" class="form-control" id="lname" name="lname" value="<?php echo htmlspecialchars($agent['lname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone_number">Phone Number</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($agent['phone_number']); ?>" required>
            </div>
            <div class="form-group">
                <label>Referral Code</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($agent['referral_code']); ?>" disabled>
            </div>
            <button type="submit" class="btn btn-primary">Update Settings</button>
        </form>

        <!-- If a client is selected, show form to update client balance -->
        <?php if ($client_id && $client): ?>
            <h3 class="mt-5">Update Client Balance</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="client_phone">Client Phone Number</label>
                    <input type="text" class="form-control" id="client_phone" value="<?php echo htmlspecialchars($client['phone_number']); ?>" disabled>
                </div>
                <div class="form-group">
                    <label for="client_balance">Client Balance</label>
                    <input type="number" class="form-control" id="client_balance" name="client_balance" value="<?php echo htmlspecialchars($client['balance']); ?>" required>
                </div>
                <button type="submit" class="btn btn-success">Update Balance</button>
            </form>
        <?php endif; ?>

        <!-- Buttons aligned to the right -->
        <div class="button-group mt-3">
            <a href="../agent_dashboard.php" class="btn btn-success">Back to Dashboard</a>
            <a href="../../actions/logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>
