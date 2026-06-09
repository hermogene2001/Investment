<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

require_once('../includes/db.php');
include('../includes/menu.php');

// Fetch pending withdrawals with phone number from the users table
$pending_withdrawals_query = "
    SELECT withdrawals.id, withdrawals.amount, withdrawals.date, users.phone_number 
    FROM withdrawals 
    JOIN users ON withdrawals.client_id = users.id 
    WHERE withdrawals.status = 'pending'";
$pending_withdrawals_result = mysqli_query($conn, $pending_withdrawals_query);
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Pending Withdrawals</h2>

    <?php if (mysqli_num_rows($pending_withdrawals_result) > 0) { ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Phone Number</th>
                    <th>Amount</th>
                    <th>Date Requested</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($withdrawal = mysqli_fetch_assoc($pending_withdrawals_result)) { ?>
                    <tr>
                        <td><?= $withdrawal['id']; ?></td>
                        <td><?= $withdrawal['phone_number']; ?></td> <!-- Phone number from users table -->
                        <td><?= number_format($withdrawal['amount'], 2); ?> RWF</td>
                        <td><?= $withdrawal['date']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p class="text-center">No pending withdrawals at the moment.</p>
    <?php } ?>
</div>

<?php include('modals.php'); // Import modals ?>
