<?php
// Include database connection
include('../includes/db_connection.php');

// Function to calculate product income and format products
function formatProducts($products, $isCompound = false) {
    foreach ($products as &$product) {
        // Calculate total income based on product type
        if ($isCompound) {
            // For compound products, calculate compounding interest
            $principal = $product['price'];
            $dailyRate = $product['daily_earning'] / 100; // Assuming this is a percentage
            $days = $product['cycle'];
            
            $finalAmount = $principal;
            for ($i = 0; $i < $days; $i++) {
                $finalAmount += $finalAmount * $dailyRate;
            }
            $product['total_income'] = $finalAmount;
        } else {
            // For regular products, simple addition
            $product['total_income'] = ($product['daily_earning'] * $product['cycle']) + $product['price'];
        }
        
        // Format currency values
        $product['price_formatted'] = number_format($product['price'], 0, '.', ',');
        $product['daily_earning_formatted'] = number_format($product['daily_earning'], 0, '.', ',');
        $product['total_income_formatted'] = number_format($product['total_income'], 0, '.', ',');
    }
    return $products;
}

// Fetch Regular Products
$regularProductsQuery = "SELECT * FROM products WHERE status = 'active' ORDER BY price ASC";
$regularStmt = $conn->prepare($regularProductsQuery);
$regularStmt->execute();
$regularResult = $regularStmt->get_result();

$regularProducts = [];
if ($regularResult->num_rows > 0) {
    while ($row = $regularResult->fetch_assoc()) {
        $regularProducts[] = $row;
    }
    $regularProducts = formatProducts($regularProducts);
}

// Fetch Compound Products
$compoundProductsQuery = "SELECT * FROM products_compound WHERE status = 'active' ORDER BY price ASC";
$compoundStmt = $conn->prepare($compoundProductsQuery);
$compoundStmt->execute();
$compoundResult = $compoundStmt->get_result();

$compoundProducts = [];
if ($compoundResult->num_rows > 0) {
    while ($row = $compoundResult->fetch_assoc()) {
        $compoundProducts[] = $row;
    }
    $compoundProducts = formatProducts($compoundProducts, true);
}

$regularStmt->close();
$compoundStmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investment Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Custom styles for Investment Products Page */
        :root {
            --primary-color: #2a5298;
            --secondary-color: #1e3c72;
            --accent-color: #4CAF50;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            background-color: #f5f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .page-header {
            text-align: center;
            margin: 2rem 0;
            color: var(--primary-color);
            font-weight: 700;
            position: relative;
        }
        
        .page-header:after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            margin: 15px auto;
            border-radius: 2px;
        }
        
        .info-section {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            color: #fff;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(30, 60, 114, 0.2);
            transition: transform 0.3s ease;
        }
        
        .info-section:hover {
            transform: translateY(-5px);
        }
        
        .info-section h4 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 600;
            color: #ffffff;
        }
        
        .info-section p {
            font-size: 1.05rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .info-section strong {
            color: #fff;
            font-weight: 600;
        }
        
        .info-section ol {
            padding-left: 1.5rem;
            margin-top: 1rem;
        }
        
        .info-section li {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin: 2rem 0;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 50%;
            height: 3px;
            background: var(--accent-color);
            margin-top: 5px;
            border-radius: 2px;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .card-text {
            margin-bottom: 0.7rem;
            line-height: 1.5;
            color: #555;
        }
        
        .text-success {
            color: var(--accent-color) !important;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(42, 82, 152, 0.3);
            transition: all 0.3s ease;
            margin-top: 1rem;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(42, 82, 152, 0.4);
        }
        
        .icon {
            margin-right: 8px;
        }
        
        .product-feature {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .product-feature i {
            color: var(--accent-color);
            margin-right: 10px;
            font-size: 1rem;
        }
        
        .profit-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 767px) {
            .card {
                margin-bottom: 2rem;
            }
            
            .info-section {
                padding: 20px;
            }
            
            .info-section h4 {
                font-size: 1.5rem;
            }
        }
        
        /* Animation for new products */
        .new-product {
            position: relative;
            overflow: hidden;
        }
        
        .new-product:before {
            content: 'NEW';
            position: absolute;
            top: 20px;
            left: -30px;
            background: var(--accent-color);
            color: white;
            padding: 5px 40px;
            transform: rotate(-45deg);
            font-size: 0.8rem;
            font-weight: bold;
            z-index: 1;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar would go here -->

    <div class="container py-5">
        <h1 class="page-header">Investment Opportunities</h1>
        
        <!-- Compound Products Section -->
        <div class="info-section">
            <h4><i class="fas fa-chart-line mr-2"></i> Compound Investments</h4>
            <p>
                Compound investments allow you to earn daily profits based on your investment amount and profit rate. 
                Your earnings are calculated daily and are reinvested automatically, helping you achieve higher returns 
                over the investment cycle. This method is ideal for individuals looking for steady and growing returns 
                over time.
            </p>
            <p>
                <strong>How It Works:</strong>
            </p>
            <ol>
                <li>Choose a product with a suitable investment cycle and profit rate</li>
                <li>Invest the specified amount and start earning daily profits</li>
                <li>Your profits are compounded daily, increasing your total income</li>
                <li>At the end of the cycle, withdraw your total earnings or reinvest</li>
            </ol>
        </div>
        
        <h3 class="section-title"><i class="fas fa-gem mr-2"></i> Compound Products</h3>
        
        <div class="row">
            <?php if (empty($compoundProducts)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i> No compound products available at the moment. Please check back soon.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($compoundProducts as $index => $product): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card <?php echo ($index == 0) ? 'new-product' : ''; ?>">
                            <div class="profit-badge">
                                <?php 
                                    $profitPercentage = (($product['total_income'] - $product['price']) / $product['price']) * 100;
                                    echo number_format($profitPercentage, 1) . '% ROI';
                                ?>
                            </div>
                            <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                
                                <div class="product-feature">
                                    <i class="fas fa-coins"></i>
                                    <p class="card-text mb-0"><strong>Daily Earning:</strong> RWF <?php echo htmlspecialchars($product['daily_earning_formatted']); ?></p>
                                </div>
                                
                                <div class="product-feature">
                                    <i class="fas fa-calendar-alt"></i>
                                    <p class="card-text mb-0"><strong>Investment Cycle:</strong> <?php echo htmlspecialchars($product['cycle']); ?> Days</p>
                                </div>
                                
                                <div class="product-feature">
                                    <i class="fas fa-tag"></i>
                                    <p class="card-text mb-0"><strong>Price:</strong> RWF <?php echo htmlspecialchars($product['price_formatted']); ?></p>
                                </div>
                                
                                <div class="product-feature">
                                    <i class="fas fa-dollar-sign"></i>
                                    <p class="card-text text-success mb-0"><strong>Total Income:</strong> RWF <?php echo htmlspecialchars($product['total_income_formatted']); ?></p>
                                </div>
                                
                                <a href="purchase_compound.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">
                                    <i class="fas fa-cart-plus icon"></i> Buy Now
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Regular Products Section -->
        <div class="info-section mt-5">
            <h4><i class="fas fa-hand-holding-usd mr-2"></i> Regular Investments</h4>
            <p>
                Regular investments offer straightforward and predictable returns. Unlike compound investments, 
                your daily profits are not reinvested but remain fixed throughout the investment cycle. This 
                approach is ideal for individuals who prefer simplicity and stability in their earnings.
            </p>
            <p>
                <strong>How It Works:</strong>
            </p>
            <ol>
                <li>Choose a product with a fixed investment cycle and profit rate</li>
                <li>Invest the specified amount and start earning daily profits immediately</li>
                <li>Your daily profits remain constant throughout the investment cycle</li>
                <li>At the end of the cycle, withdraw your initial investment along with the accumulated profit</li>
            </ol>
        </div>
        
        <h3 class="section-title"><i class="fas fa-balance-scale mr-2"></i> Regular Products</h3>
        
        <div class="row">
            <?php if (empty($regularProducts)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i> No regular products available at the moment. Please check back soon.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($regularProducts as $index => $product): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card <?php echo ($index == 0) ? 'new-product' : ''; ?>">
                            <div class="profit-badge">
                                <?php 
                                    $profitPercentage = (($product['total_income'] - $product['price']) / $product['price']) * 100;
                                    echo number_format($profitPercentage, 1) . '% ROI';
                                ?>
                            </div>
                            <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                
                                <div class="product-feature">
                                    <i class="fas fa-coins"></i>
                                    <p class="card-text mb-0"><strong>Daily Earning:</strong> RWF <?php echo htmlspecialchars($product['daily_earning_formatted']); ?></p>
                                </div>
                                
                                <div class="product-feature">
                                    <i class="fas fa-calendar-alt"></i>
                                    <p class="card-text mb-0"><strong>Investment Cycle:</strong> <?php echo htmlspecialchars($product['cycle']); ?> Days</p>
                                </div>
                                
                                <div class="product-feature">
                                    <i class="fas fa-tag"></i>
                                    <p class="card-text mb-0"><strong>Price:</strong> RWF <?php echo htmlspecialchars($product['price_formatted']); ?></p>
                                </div>
                                
                                <div class="product-feature">
                                    <i class="fas fa-dollar-sign"></i>
                                    <p class="card-text text-success mb-0"><strong>Total Income:</strong> RWF <?php echo htmlspecialchars($product['total_income_formatted']); ?></p>
                                </div>
                                
                                <a href="purchase_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">
                                    <i class="fas fa-cart-plus icon"></i> Buy Now
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer would go here -->

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>