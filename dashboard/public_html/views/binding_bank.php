<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../includes/db.php';

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize user input
    $bankName = htmlspecialchars($_POST['bank_name']);
    $accountNumber = htmlspecialchars($_POST['account_number']);
    $accountHolder = htmlspecialchars($_POST['account_holder']);

    // Insert or update bank details in the database
    $sql = "REPLACE INTO user_banks (user_id, bank_name, account_number, account_holder) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $userId, $bankName, $accountNumber, $accountHolder);

    if ($stmt->execute()) {
        $successMessage = "Bank details successfully updated!";
    } else {
        $errorMessage = "Failed to update bank details. Please try again.";
    }

    $stmt->close();
}

$sql = "SELECT bank_name, account_number, account_holder FROM user_banks WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($bankName, $accountNumber, $accountHolder);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bind Bank</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #003f3c;
           
        }
        .bank-card {
            margin-top: 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .bank-card h4 {
            margin-bottom: 20px;
            color: #007bff;
        }

        /* Fixed bottom navbar styles */
        .fixed-bottom {
            background-color: #f8f9fa;
            padding: 10px 0;
        }

        .fixed-bottom .nav-link {
            text-align: center;
            color: #343a40;
        }

        .fixed-bottom .nav-link i {
            font-size: 22px;
        }

        .fixed-bottom .nav-link:hover {
            color: #007bff;
            border-radius: 10px;
        }
        .container{
            margin-bottom: 70px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="bank-card">
        <h4>Bind Bank Account</h4>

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

        <!-- Bank binding form -->
        <form action="binding_bank.php" method="POST">
            <div class="mb-3">
                <label for="bank_name" class="form-label">Bank Name</label>
                <select name="bank_name" id="bank_name" class="form-control" required>
                    <option value="MTN Mobile Money" <?php echo (isset($bankName) && $bankName == 'MTN Mobile Money') ? 'selected' : ''; ?>>MTN Mobile Money</option>
                    <option value="Airtel Money" <?php echo (isset($bankName) && $bankName == 'Airtel Money') ? 'selected' : ''; ?>>Airtel Money</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="account_number" class="form-label">Account Number</label>
                <input type="text" name="account_number" id="account_number" min='10' class="form-control" required value="<?php echo isset($accountNumber) ? htmlspecialchars($accountNumber) : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="account_holder" class="form-label">Account Holder Name</label>
                <input type="text" name="account_holder" id="account_holder" class="form-control" required value="<?php echo isset($accountHolder) ? htmlspecialchars($accountHolder) : ''; ?>">
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

<!-- Fixed Bottom Navbar -->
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
