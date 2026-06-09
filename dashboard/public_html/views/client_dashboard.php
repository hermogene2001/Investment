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

// Fetch user balance
$user_query = "SELECT balance FROM users WHERE id = '$clientId'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);
$user_balance = $user['balance'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">
    <style>
        /* body {
            background-color: #f7f7fc;
        } */
        body {
            background-color: #003f3c;
        }
        .container {
            padding-bottom: 70px; /* Adjust this value based on your navbar height */
        }
        .product-card {
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .product-info {
            flex-grow: 1;
            display: flex;
            align-items: center;
        }
        .product-info img {
            width: 70px; /* Adjusted size */
            height: 70px; /* Adjusted size */
            margin-right: 15px;
            border-radius: 5px;
            object-fit: cover; /* Ensures the image maintains aspect ratio */
        }
        .product-info h5 {
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .product-info p {
            margin-bottom: 5px;
            font-size: 14px;
        }
        .buy-btn {
            background-color: orange;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-transform: uppercase;
            border: none;
            font-weight: bold;
            cursor: pointer; /* Cursor changes to pointer */
        }
        .price-tag {
            font-size: 18px;
            color: red;
            font-weight: bold;
        }
    </style>
    <script>
        function buyProduct(productId, price) {
            const userBalance = <?php echo $user_balance; ?>;
            if (userBalance >= price) {
                if (confirm("Are you sure you want to buy this product?")) {
                    window.location.href = "../actions/buy_product.php?product_id=" + productId;
                }
            } else {
                alert("Insufficient balance. Please top up your account.");
            }
        }
    </script>
</head>
<body>
<?php include 'about.php'; ?>
<div class="container mt-4">
    
    
    <h3 class=" text-light">Product List</h3>

    <?php
    // Fetch available products from the database
    $product_query = "SELECT id, name, daily_earning, cycle, price, image FROM products WHERE status = 'active'";
    $product_result = mysqli_query($conn, $product_query);
    
    while ($product = mysqli_fetch_assoc($product_result)):
    $total_income =($product['daily_earning'] * $product['cycle'])+ $product['price']  ?>
    
        <div class="product-card">
            <div class="product-info">
                <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div>
                    <h5 class='text-center'><?php echo htmlspecialchars($product['name']); ?> <i class="fas fa-crown"></i></h5>
                    <p>Daily earnings <span class="price-tag"><?php echo number_format($product['daily_earning'], 2); ?></span> RWF</p>
                    <p>Day cycle <strong><?php echo htmlspecialchars($product['cycle']); ?></strong> Days </p>
                    <p>Product Price <span class="price-tag"><?php echo number_format($product['price'], 2); ?></span> RWF </p>
                    <p><strong>Total Income: </strong><span class="price-tag"><?php echo number_format($total_income, 2); ?></span> RWF </p>
                </div>
            </div>
            <button class="buy-btn" onclick="buyProduct(<?php echo $product['id']; ?>, <?php echo $product['price']; ?>)">Buy</button>
        </div>
    <?php endwhile; ?>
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
<script src="styles.js"></script>
<!-- In your HTML file or dashboard -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Send an AJAX request to trigger the daily earnings script
    $.ajax({
        url: 'credit_daily_earnings.php', // PHP script that credits daily earnings
        type: 'GET',
        success: function(response) {
            console.log("Daily earnings credited successfully.");
        },
        error: function(xhr, status, error) {
            console.log("Error crediting daily earnings: " + error);
        }
    });
});
</script>

</body>
</html>
