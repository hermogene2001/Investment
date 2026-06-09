<?php include('investments.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Investments | King Investment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            padding-top: 70px;
        }

        .container {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            margin-bottom: 80px;
        }

        h2, h4 {
            color: #2c3e50;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h4 {
            margin-bottom: 0;
        }

        .summary-card {
            background: linear-gradient(135deg, #1a237e, #283593);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .summary-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .summary-value {
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .regular-card .card-header {
            background: linear-gradient(135deg, #1a237e, #283593);
            color: #fff;
            border-radius: 15px 15px 0 0;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .compound-card .card-header {
            background: linear-gradient(135deg, #006064, #00838f);
            color: #fff;
            border-radius: 15px 15px 0 0;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        .card-body p {
            margin-bottom: 10px;
            font-size: 0.95rem;
            color: #34495e;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1a237e, #283593);
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: transform 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #283593, #1a237e);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #006064, #00838f);
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: transform 0.3s;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #00838f, #006064);
            transform: translateY(-2px);
        }

        .nav-tabs {
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 25px;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 10px 20px;
        }

        .nav-tabs .nav-link.active {
            color: #1a237e;
            background-color: transparent;
            border-bottom: 3px solid #1a237e;
        }

        .progress {
            height: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .badge-premium {
            background-color: #ffc107;
            color: #212121;
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 12px;
            margin-left: 8px;
        }

        .daily-earning {
            color: #2e7d32;
            font-weight: 600;
        }

        .card-footer {
            background: transparent;
            border-top: 1px solid #e0e0e0;
            padding: 15px 20px;
        }

        footer {
            background: linear-gradient(135deg, #1a237e, #283593);
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        .investment-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #cfd8dc;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include('nav.php'); ?>

    <div class="container">
        <h2 class="text-center mb-4">My Investment Portfolio</h2>

        <!-- Investment Summary -->
        <div class="summary-card">
            <h3>Portfolio Overview</h3>
            <div class="row">
                <div class="col-md-6">
                    <div class="summary-item">
                        <span>Total Investments:</span>
                        <span class="summary-value">
                            <?php 
                                $total_investments = $active_regular_result->num_rows + $active_compound_result->num_rows;
                                echo $total_investments;
                            ?>
                        </span>
                    </div>
                    <div class="summary-item">
                        <span>Active Investments:</span>
                        <span class="summary-value"><?php echo $active_regular_result->num_rows + $active_compound_result->num_rows; ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Completed Investments:</span>
                        <span class="summary-value"><?php echo $completed_regular_result->num_rows + $completed_compound_result->num_rows; ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="summary-item">
                        <span>Total Invested Amount:</span>
                        <span class="summary-value">
                            <?php
                                // Calculate total investment amount
                                $total_amount = 0;
                                
                                // Reset the result pointer
                                if ($active_regular_result->num_rows > 0) {
                                    $active_regular_result->data_seek(0);
                                    while($row = $active_regular_result->fetch_assoc()) {
                                        $total_amount += $row['price'];
                                    }
                                }
                                
                                if ($active_compound_result->num_rows > 0) {
                                    $active_compound_result->data_seek(0);
                                    while($row = $active_compound_result->fetch_assoc()) {
                                        $total_amount += $row['price'];
                                    }
                                }
                                
                                echo 'RWF ' . number_format($total_amount, 2);
                            ?>
                        </span>
                    </div>
                    <div class="summary-item">
                        <span>Daily Earnings:</span>
                        <span class="summary-value daily-earning">
                            <?php
                                // Calculate daily earnings
                                $daily_earnings = 0;
                                
                                // Reset the result pointer
                                if ($active_regular_result->num_rows > 0) {
                                    $active_regular_result->data_seek(0);
                                    while($row = $active_regular_result->fetch_assoc()) {
                                        $daily_earnings += $row['daily_earning'];
                                    }
                                }
                                
                                if ($active_compound_result->num_rows > 0) {
                                    $active_compound_result->data_seek(0);
                                    while($row = $active_compound_result->fetch_assoc()) {
                                        $daily_earnings += $row['daily_earning'];
                                    }
                                }
                                
                                echo 'RWF ' . number_format($daily_earnings, 2);
                            ?>
                        </span>
                    </div>
                    <div class="summary-item">
                        <span>Monthly Projected:</span>
                        <span class="summary-value daily-earning">RWF <?php echo number_format($daily_earnings * 30, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons for actions -->
        <div class="row mb-4">
            <div class="col-md-6 text-center mb-3 mb-md-0">
                <a href="available_investments.php" class="btn btn-primary btn-lg w-75">
                    <i class="fas fa-plus-circle me-2"></i> New Investment
                </a>
            </div>
            <div class="col-md-6 text-center">
                <a href="#" class="btn btn-secondary btn-lg w-75">
                    <i class="fas fa-calculator me-2"></i> Investment Calculator
                </a>
            </div>
        </div>

        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="investmentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">Active Investments</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">Completed Investments</button>
            </li>
        </ul>

        <!-- Tab content -->
        <div class="tab-content" id="investmentTabsContent">
            <!-- Active Investments Tab -->
            <div class="tab-pane fade show active" id="active" role="tabpanel" aria-labelledby="active-tab">
                <div class="row">
                    <!-- Regular Investments Section -->
                    <?php if ($active_regular_result->num_rows > 0): ?>
                        <?php 
                            // Reset the result pointer
                            $active_regular_result->data_seek(0);
                            while ($active_regular = $active_regular_result->fetch_assoc()): 
                                // Calculate progress percentage
                                $purchase_date = new DateTime($active_regular['purchase_date']);
                                $today = new DateTime();
                                $days_passed = $today->diff($purchase_date)->days;
                                $progress_percentage = min(100, ($days_passed / $active_regular['cycle']) * 100);
                        ?>
                            <div class="col-md-4 mb-4">
                                <div class="card regular-card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <strong><?php echo htmlspecialchars($active_regular['name']); ?></strong>
                                        <span class="badge bg-primary">Regular</span>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Initial Investment:</strong> RWF <?php echo number_format($active_regular['price'], 2); ?></p>
                                        <p><strong>Daily Earning:</strong> <span class="daily-earning">RWF <?php echo number_format($active_regular['daily_earning'], 2); ?></span></p>
                                        <p><strong>Investment Period:</strong> <?php echo htmlspecialchars($active_regular['cycle']); ?> days</p>
                                        <p><strong>Total Return:</strong> RWF <?php echo number_format($active_regular['daily_earning'] * $active_regular['cycle'], 2); ?></p>
                                        <p><strong>Started:</strong> <?php echo date('F j, Y', strtotime($active_regular['purchase_date'])); ?></p>
                                        <p><strong>Days Remaining:</strong> <?php echo max(0, $active_regular['cycle'] - $days_passed); ?> of <?php echo $active_regular['cycle']; ?></p>
                                        
                                        <div class="progress-section">
                                            <div class="d-flex justify-content-between">
                                                <small>Progress</small>
                                                <small><?php echo round($progress_percentage, 1); ?>%</small>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $progress_percentage; ?>%" aria-valuenow="<?php echo $progress_percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="card-footer">
                                        <div class="investment-actions">
                                            <a href="investment_details.php?id=<?php echo $active_regular['id']; ?>&type=regular" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-chart-line me-1"></i> Details
                                            </a>
                                            <a href="reinvest.php?id=<?php echo $active_regular['id']; ?>&type=regular" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-sync me-1"></i> Reinvest
                                            </a>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <!-- Compound Investments Section -->
                    <?php if ($active_compound_result->num_rows > 0): ?>
                        <?php 
                            // Reset the result pointer
                            $active_compound_result->data_seek(0);
                            while ($active_compound = $active_compound_result->fetch_assoc()): 
                                // Calculate progress percentage
                                $purchase_date = new DateTime($active_compound['purchase_date']);
                                $maturity_date = new DateTime($active_compound['maturity_date']);
                                $today = new DateTime();
                                $total_days = $purchase_date->diff($maturity_date)->days;
                                $days_passed = $today->diff($purchase_date)->days;
                                $progress_percentage = min(100, ($days_passed / $total_days) * 100);
                        ?>
                            <div class="col-md-4 mb-4">
                                <div class="card compound-card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <strong><?php echo htmlspecialchars($active_compound['name']); ?></strong>
                                        <span class="badge bg-info">Compound</span>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Initial Investment:</strong> RWF <?php echo number_format($active_compound['price'], 2); ?></p>
                                        <p><strong>Daily Earning:</strong> <span class="daily-earning">RWF <?php echo number_format($active_compound['daily_earning'], 2); ?></span></p>
                                        <p><strong>Investment Period:</strong> <?php echo htmlspecialchars($active_compound['cycle']); ?> days</p>
                                        <p><strong>Projected Return:</strong> RWF <?php 
                                            // Simplified compound interest calculation
                                            $principal = $active_compound['price'];
                                            $daily_rate = ($active_compound['daily_earning'] / $principal);
                                            $days = $active_compound['cycle'];
                                            $compound_return = $principal * pow((1 + $daily_rate), $days);
                                            echo number_format($compound_return, 2); 
                                        ?></p>
                                        <p><strong>Started:</strong> <?php echo date('F j, Y', strtotime($active_compound['purchase_date'])); ?></p>
                                        <p><strong>Maturity Date:</strong> <?php echo date('F j, Y', strtotime($active_compound['maturity_date'])); ?></p>
                                        
                                        <div class="progress-section">
                                            <div class="d-flex justify-content-between">
                                                <small>Progress</small>
                                                <small><?php echo round($progress_percentage, 1); ?>%</small>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $progress_percentage; ?>%" aria-valuenow="<?php echo $progress_percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="investment-actions">
                                            <a href="investment_details.php?id=<?php echo $active_compound['id']; ?>&type=compound" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-chart-line me-1"></i> Details
                                            </a>
                                            <a href="compound_projection.php?id=<?php echo $active_compound['id']; ?>" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-chart-bar me-1"></i> Projection
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if ($active_regular_result->num_rows == 0 && $active_compound_result->num_rows == 0): ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="fas fa-hand-holding-usd"></i>
                                <h5>No Active Investments</h5>
                                <p>You don't have any active investments at the moment.</p>
                                <a href="available_investments.php" class="btn btn-primary mt-2">Explore Investment Options</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Completed Investments Tab -->
            <div class="tab-pane fade" id="completed" role="tabpanel" aria-labelledby="completed-tab">
                <div class="row">
                    <!-- Completed Regular Investments -->
                    <?php if ($completed_regular_result->num_rows > 0): ?>
                        <?php while ($completed_regular = $completed_regular_result->fetch_assoc()): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card regular-card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <strong><?php echo htmlspecialchars($completed_regular['name']); ?></strong>
                                        <span class="badge bg-success">Completed</span>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Initial Investment:</strong> RWF <?php echo number_format($completed_regular['price'], 2); ?></p>
                                        <p><strong>Daily Earning:</strong> RWF <?php echo number_format($completed_regular['daily_earning'], 2); ?></p>
                                        <p><strong>Investment Period:</strong> <?php echo htmlspecialchars($completed_regular['cycle']); ?> days</p>
                                        <p><strong>Total Return:</strong> RWF <?php echo number_format($completed_regular['daily_earning'] * $completed_regular['cycle'], 2); ?></p>
                                        <p><strong>Started:</strong> <?php echo date('F j, Y', strtotime($completed_regular['purchase_date'])); ?></p>
                                        <p><strong>Completed:</strong> <?php 
                                            $complete_date = date('Y-m-d', strtotime($completed_regular['purchase_date'] . ' + ' . $completed_regular['cycle'] . ' days'));
                                            echo date('F j, Y', strtotime($complete_date)); 
                                        ?></p>
                                        
                                        <div class="progress-section">
                                            <div class="d-flex justify-content-between">
                                                <small>Progress</small>
                                                <small>100%</small>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="investment-actions">
                                            <a href="investment_details.php?id=<?php echo $completed_regular['id']; ?>&type=regular&status=completed" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-chart-line me-1"></i> Details
                                            </a>
                                            <a href="reinvest.php?id=<?php echo $completed_regular['id']; ?>&type=regular" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-sync me-1"></i> Reinvest
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <!-- Completed Compound Investments -->
                    <?php if ($completed_compound_result->num_rows > 0): ?>
                        <?php while ($completed_compound = $completed_compound_result->fetch_assoc()): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card compound-card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <strong><?php echo htmlspecialchars($completed_compound['name']); ?></strong>
                                        <span class="badge bg-success">Completed</span>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Initial Investment:</strong> RWF <?php echo number_format($completed_compound['price'], 2); ?></p>
                                        <p><strong>Daily Earning:</strong> RWF <?php echo number_format($completed_compound['daily_earning'], 2); ?></p>
                                        <p><strong>Investment Period:</strong> <?php echo htmlspecialchars($completed_compound['cycle']); ?> days</p>
                                        <p><strong>Final Return:</strong> RWF <?php 
                                            // Simplified compound interest calculation for completed investments
                                            $principal = $completed_compound['price'];
                                            $daily_rate = ($completed_compound['daily_earning'] / $principal);
                                            $days = $completed_compound['cycle'];
                                            $compound_return = $principal * pow((1 + $daily_rate), $days);
                                            echo number_format($compound_return, 2); 
                                        ?></p>
                                        <p><strong>Started:</strong> <?php 
                                            $start_date = date('Y-m-d', strtotime($completed_compound['maturity_date'] . ' - ' . $completed_compound['cycle'] . ' days'));
                                            echo date('F j, Y', strtotime($start_date)); 
                                        ?></p>
                                        <p><strong>Matured On:</strong> <?php echo date('F j, Y', strtotime($completed_compound['maturity_date'])); ?></p>
                                        
                                        <div class="progress-section">
                                            <div class="d-flex justify-content-between">
                                                <small>Progress</small>
                                                <small>100%</small>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="investment-actions">
                                            <a href="investment_details.php?id=<?php echo $completed_compound['id']; ?>&type=compound&status=completed" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-chart-line me-1"></i> Details
                                            </a>
                                            <a href="reinvest.php?id=<?php echo $completed_compound['id']; ?>&type=compound" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-sync me-1"></i> Reinvest
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if ($completed_regular_result->num_rows == 0 && $completed_compound_result->num_rows == 0): ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="fas fa-history"></i>
                                <h5>No Completed Investments</h5>
                                <p>You don't have any completed investments yet.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialize tooltips
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
</body>
</html>