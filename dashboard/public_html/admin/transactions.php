<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}
require_once('../includes/db.php');
include('../includes/menu.php');

// Default query (if no search term is provided)
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Modify the SQL query to include the search parameter
$transactions_query = "
    SELECT t.*, u.phone_number 
    FROM transactions t 
    JOIN users u ON t.client_id = u.id 
    WHERE u.phone_number LIKE ? OR t.transaction_type LIKE ?
    ORDER BY t.transaction_type, t.date DESC
";

// Prepare the statement to prevent SQL injection
$stmt = $conn->prepare($transactions_query);

// Bind the search parameter
$search = '%' . $search_query . '%';
$stmt->bind_param('ss', $search, $search); // Both phone_number and transaction_type are string types
$stmt->execute();
$transactions_result = $stmt->get_result();

$current_type = null; // Variable to track the current transaction type
?>

<div class="container mt-5">
    <h2>All Transactions</h2>

    <!-- Search Form with live search -->
    <form id="searchForm" method="GET" class="mb-3">
        <input type="text" name="search" id="searchInput" class="form-control" value="<?= htmlspecialchars($search_query); ?>" placeholder="Search by phone number or transaction type">
    </form>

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
            <?php while ($transaction = mysqli_fetch_assoc($transactions_result)) { 
                if ($current_type !== $transaction['transaction_type']) {
                    // Display a header row for each new transaction type
                    $current_type = $transaction['transaction_type'];
            ?>
                <tr class="table-primary">
                    <td colspan="5"><strong><?= ucfirst($current_type); ?> Transactions</strong></td>
                </tr>
            <?php } ?>
                <tr>
                    <td><?= $transaction['id']; ?></td>
                    <td><?= $transaction['phone_number']; ?></td>
                    <td><?= $transaction['amount']; ?></td>
                    <td><?= ucfirst($transaction['transaction_type']); ?></td>
                    <td><?= $transaction['date']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Event listener for the search input
    $('#searchInput').on('input', function() {
        var query = $(this).val();

        $.ajax({
            url: 'search_transactions.php', // Separate PHP file for handling the search
            method: 'GET',
            data: { search: query },
            success: function(response) {
                // Update the table with new results
                $('#transactionsTable').html(response);
            }
        });
    });
});
</script>

<?php
$stmt->close();
$conn->close();
?>
