<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}
require_once('../includes/db.php');
include('../includes/menu.php');

$products_query = "SELECT * FROM products";
$products_result = mysqli_query($conn, $products_query);
?>

<div class="container mt-5">
    <h2>All Products</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Daily Earning</th>
                <th>Cycle</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($product = mysqli_fetch_assoc($products_result)) { ?>
                <tr>
                    <td><?= $product['id']; ?></td>
                    <td><?= $product['name']; ?></td>
                    <td><img src="../uploads/<?= $product['image']; ?>" width="50"></td>
                    <td><?= $product['daily_earning']; ?></td>
                    <td><?= $product['cycle']; ?></td>
                    <td><?= $product['price']; ?></td>
                    <td>
                        <span class="badge bg-<?= $product['status'] === 'active' ? 'success' : 'danger'; ?>">
                            <?= ucfirst($product['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="../views/edit_product.php?id=<?= $product['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="../actions/delete_product.php?id=<?= $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete product?')">Delete</a>
                        <a href="../actions/toggle_product_status.php?id=<?= $product['id']; ?>" class="btn btn-info btn-sm">
                            <?= $product['status'] === 'active' ? 'Stop' : 'Activate'; ?>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
