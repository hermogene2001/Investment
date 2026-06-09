<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

require_once('../includes/db.php');
include('../includes/menu.php');

// Fetch pending recharges with phone number from the users table
$pending_recharges_query = "
    SELECT recharges.id, recharges.amount, recharges.recharge_time, users.phone_number 
    FROM recharges 
    JOIN users ON recharges.client_id = users.id 
    WHERE recharges.status = 'pending'";
$pending_recharges_result = mysqli_query($conn, $pending_recharges_query);
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Pending Recharges</h2>

    <?php if (mysqli_num_rows($pending_recharges_result) > 0) { ?>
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
                <?php while ($recharge = mysqli_fetch_assoc($pending_recharges_result)) { ?>
                    <tr>
                        <td><?= $recharge['id']; ?></td>
                        <td><?= $recharge['phone_number']; ?></td> <!-- Phone number from users table -->
                        <td><?= number_format($recharge['amount'], 2); ?> RWF</td>
                        <td><?= $recharge['recharge_time']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p class="text-center">No pending recharges at the moment.</p>
    <?php } ?>
</div>

<?php include('modals.php'); // Import modals ?>
