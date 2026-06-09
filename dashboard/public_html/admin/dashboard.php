<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

require_once('../includes/db.php');
include('../includes/menu.php');

// Get count of users
$user_count_query = "SELECT COUNT(*) AS total_users FROM users WHERE role != 'admin'";
$user_count_result = mysqli_query($conn, $user_count_query);
$user_count = mysqli_fetch_assoc($user_count_result)['total_users'];

// Get count of products
$product_count_query = "SELECT COUNT(*) AS total_products FROM products";
$product_count_result = mysqli_query($conn, $product_count_query);
$product_count = mysqli_fetch_assoc($product_count_result)['total_products'];

// Get pending withdrawals
$pending_actions_query = "SELECT COUNT(*) AS pending_actions FROM withdrawals WHERE status = 'pending'";
$pending_actions_result = mysqli_query($conn, $pending_actions_query);
$pending_actions = mysqli_fetch_assoc($pending_actions_result)['pending_actions'];

// Get pending recharges
$pending_recharges_query = "SELECT COUNT(*) AS pending_recharges FROM recharges WHERE status = 'pending'";
$pending_recharges_result = mysqli_query($conn, $pending_recharges_query);
$pending_recharges = mysqli_fetch_assoc($pending_recharges_result)['pending_recharges'];

// Get count of transactions
$transaction_count_query = "SELECT COUNT(*) AS total_transactions FROM transactions";
$transaction_count_result = mysqli_query($conn, $transaction_count_query);
$total_transactions = mysqli_fetch_assoc($transaction_count_result)['total_transactions'];

// Fetch social media links from the database
$social_links_query = "SELECT * FROM social_links WHERE id = 1";
$social_links_result = mysqli_query($conn, $social_links_query);
$social_links = mysqli_fetch_assoc($social_links_result);
?>

<div class="container mt-5">
    <div class="row">
        <div class="col text-center">
            <h1 class="mb-4">Admin Dashboard</h1>
        </div>
    </div>
<?php include'../includes/Real_Time.php' ?>
    <!-- Key Metrics Section -->
    <div class="row text-center mb-5">
        <!-- Total Users Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="card-title text-primary">Total Users</h5>
                    <p class="card-text fs-4"><?= $user_count; ?></p>
                    <a href="users.php" class="btn btn-outline-primary btn-sm">View All Users</a>
                </div>
            </div>
        </div>
        
        <!-- Total Products Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="card-title text-success">Total Products</h5>
                    <p class="card-text fs-4"><?= $product_count; ?></p>
                    <a href="products.php" class="btn btn-outline-success btn-sm">View All Products</a>
                </div>
            </div>
        </div>

        <!-- Pending Withdrawals Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-warning">
                <div class="card-body">
                    <h5 class="card-title text-warning">Pending Withdrawals</h5>
                    <p class="card-text fs-4"><?= $pending_actions; ?></p>
                    <a href="pending_withdrawals.php" class="btn btn-outline-warning btn-sm">View Withdrawals</a>
                </div>
            </div>
        </div>

        <!-- Pending Recharges Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-info">
                <div class="card-body">
                    <h5 class="card-title text-info">Pending Recharges</h5>
                    <p class="card-text fs-4"><?= $pending_recharges; ?></p>
                    <a href="pending_recharges.php" class="btn btn-outline-info btn-sm">View Recharges</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Card -->
    <div class="row text-center mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm border-dark">
                <div class="card-body">
                    <h5 class="card-title text-dark">Total Transactions</h5>
                    <p class="card-text fs-4"><?= $total_transactions; ?></p>
                    <a href="transactions.php" class="btn btn-outline-dark btn-sm">View All Transactions</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Social Media Links Section -->
    <?php include 'update_social_links.php';?>
    
<br><br><br><br>
    <!-- Action Buttons to trigger modals -->
    <div class="row justify-content-center">
        <div class="col-md-4 mb-3">
            <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="fas fa-key me-2"></i>Change Password
            </button>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#createAgentModal">
                <i class="fas fa-user-plus me-2"></i>Create New Agent
            </button>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="fas fa-box-open me-2"></i>Add New Product
            </button>
        </div>
    </div>
</div>

<?php include('modals.php'); // Import modals ?>
