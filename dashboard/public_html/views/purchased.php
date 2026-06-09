<?php
session_start();
if ($_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

// Database connection
require_once('../includes/db.php');

// Fetch active purchases
$client_id = $_SESSION['user_id'];
$active_query = "
    SELECT products.name, products.price, products.daily_earning, products.cycle, purchases.purchase_date 
    FROM purchases 
    JOIN products ON purchases.product_id = products.id 
    WHERE purchases.client_id = ? 
    AND (CURDATE() <= DATE_ADD(purchases.purchase_date, INTERVAL products.cycle DAY))
    ORDER BY purchases.purchase_date DESC
";
$active_stmt = $conn->prepare($active_query);
$active_stmt->bind_param("i", $client_id);
$active_stmt->execute();
$active_result = $active_stmt->get_result();

// Fetch completed purchases
$completed_query = "
    SELECT products.name, products.price, products.daily_earning, products.cycle, purchases.purchase_date 
    FROM purchases 
    JOIN products ON purchases.product_id = products.id 
    WHERE purchases.client_id = ? 
    AND (CURDATE() > DATE_ADD(purchases.purchase_date, INTERVAL products.cycle DAY))
    ORDER BY purchases.purchase_date DESC
";
$completed_stmt = $conn->prepare($completed_query);
$completed_stmt->bind_param("i", $client_id);
$completed_stmt->execute();
$completed_result = $completed_stmt->get_result();

// Close the database connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>

    <!-- Bootstrap CSS (CDN via jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for icons (CDN via jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #003f3c;
        }
        h2, .inf, h3 {
            color: #fff;
        }
        b {
            color: #ffc219;
        }
        .container {
            margin-bottom: 70px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Welcome, Client!</h2>
        <p class="inf">Manage your investments and view profits.</p>

        <!-- Active Purchases Section -->
        <h3>Active Purchases</h3>
        <div class="row">
            <?php if ($active_result->num_rows > 0) { ?>
                <?php while($purchase = $active_result->fetch_assoc()) { ?>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($purchase['name']); ?></h5>
                                <p class="card-text">Price: <b><?php echo htmlspecialchars($purchase['price']); ?> RWF</b></p>
                                <p class="card-text">Daily Earnings: <b><?php echo htmlspecialchars($purchase['daily_earning']); ?> RWF</b></p>
                                <p class="card-text">Cycle: <b><?php echo htmlspecialchars($purchase['cycle']); ?></b> days</p>
                                <p class="card-text">Purchased on: <b><u><?php echo date("Y-m-d", strtotime($purchase['purchase_date'])); ?></u></b></p>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No active purchases found.</p>
            <?php } ?>
        </div>

        <!-- Completed Purchases Section -->
        <h3>Completed Purchases</h3>
        <div class="row">
            <?php if ($completed_result->num_rows > 0) { ?>
                <?php while($purchase = $completed_result->fetch_assoc()) { ?>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($purchase['name']); ?></h5>
                                <p class="card-text">Price: <b><?php echo htmlspecialchars($purchase['price']); ?> RWF</b></p>
                                <p class="card-text">Daily Earnings: <b><?php echo htmlspecialchars($purchase['daily_earning']); ?> RWF</b></p>
                                <p class="card-text">Cycle: <b><?php echo htmlspecialchars($purchase['cycle']); ?></b> days</p>
                                <p class="card-text">Purchased on: <b><u><?php echo date("Y-m-d", strtotime($purchase['purchase_date'])); ?></u></b></p>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No completed purchases found.</p>
            <?php } ?>
        </div>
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
</body>
</html>
