<?php
session_start();
require_once('../includes/db_connection.php');

// Check if the user is logged in as an admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>King Investment | Admin Transactions</title>

    <!-- Font awesome -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Sandstone Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap Datatables -->
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <!-- Bootstrap social button library -->
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <!-- Bootstrap select -->
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <!-- Bootstrap file input -->
    <link rel="stylesheet" href="css/fileinput.min.css">
    <!-- Awesome Bootstrap checkbox -->
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <!-- Admin Stye -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
    </style>
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2>All Transactions</h2>

                        <!-- Search Form -->
                        <form id="searchForm" method="GET" class="mb-3">
                            <input type="text" name="search" id="searchInput" class="form-control" 
                                   value="<?= htmlspecialchars($_GET['search'] ?? ''); ?>" 
                                   placeholder="Search by phone number or transaction type">
                        </form>

                        <?php
                        $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

                        // SQL Query to fetch transactions, ordered by transaction type and date
                        $transactions_query = "
                            SELECT t.*, u.phone_number 
                            FROM transactions t 
                            JOIN users u ON t.user_id = u.id 
                            WHERE u.phone_number LIKE ? OR t.transaction_type LIKE ?
                            ORDER BY t.transaction_type, t.transaction_date DESC
                        ";

                        // Prepare statement
                        $stmt = $conn->prepare($transactions_query);

                        // Bind search parameter
                        $search = '%' . $search_query . '%';
                        $stmt->bind_param('ss', $search, $search);
                        $stmt->execute();
                        $transactions_result = $stmt->get_result();

                        $current_type = null; // To track grouped transactions
                        ?>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User Phone</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="transactionsTable">
                                <?php while ($transaction = $transactions_result->fetch_assoc()) { 
                                    if ($current_type !== $transaction['transaction_type']) {
                                        // Display a new section header when transaction type changes
                                        $current_type = $transaction['transaction_type'];
                                ?>
                                    <tr class="table-primary">
                                        <td colspan="5"><strong><?= ucfirst(htmlspecialchars($current_type)); ?> Transactions</strong></td>
                                    </tr>
                                <?php } ?>
                                    <tr>
                                        <td><?= htmlspecialchars($transaction['id']); ?></td>
                                        <td><?= htmlspecialchars($transaction['phone_number']); ?></td>
                                        <td><?= number_format($transaction['amount'], 2); ?></td>
                                        <td><?= ucfirst(htmlspecialchars($transaction['transaction_type'])); ?></td>
                                        <td><?= htmlspecialchars($transaction['transaction_date']); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery for AJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Live search functionality
            $('#searchInput').on('input', function() {
                var query = $(this).val();

                $.ajax({
                    url: 'search/search_transactions.php', // Handles live search
                    method: 'GET',
                    data: { search: query },
                    success: function(response) {
                        $('#transactionsTable').html(response);
                    }
                });
            });
        });
    </script>

    <!-- Loading Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>
</body>
</html>