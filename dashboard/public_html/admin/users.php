<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}
require_once('../includes/db.php');
include('../includes/menu.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <!-- Add Bootstrap and jQuery CDNs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .edit-btn {
            display: inline-flex;
            align-items: center;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .edit-btn:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .edit-btn i {
            margin-right: 8px;
        }
        .fas {
            font-size: 16px;
        }
        .edit-btn:focus {
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>All Users</h2>
        <div class="mb-3">
            <input type="text" id="searchPhone" class="form-control" placeholder="Search by phone number...">
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Names</th>
                    <th>Phone Number</th>
                    <th>Referral Code</th>
                    <th>Balance</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="userTable">
                <!-- Dynamic content will be loaded here -->
            </tbody>
        </table>

        <!-- Edit User Modal -->
        <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../actions/update_user.php" method="POST">
                            <input type="hidden" name="id" value="">
                            <div class="mb-3">
                                <label for="editPhoneNumber" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="editPhoneNumber" name="phone_number" required>
                            </div>
                            <div class="mb-3">
                                <label for="editRole" class="form-label">Role</label>
                                <select class="form-select" id="editRole" name="role" required>
                                    <option value="client">Client</option>
                                    <option value="agent">Agent</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="editBalance" class="form-label">Balance</label>
                                <input type="number" step="0.01" class="form-control" id="editBalance" name="balance" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Load all users initially
        loadUsers('');

        // Fetch users dynamically as the admin types
        $('#searchPhone').on('keyup', function() {
            const query = $(this).val();
            loadUsers(query);
        });

        function loadUsers(query) {
            $.ajax({
                url: '../actions/search_users.php',
                method: 'GET',
                data: { phone: query },
                success: function(data) {
                    $('#userTable').html(data);
                }
            });
        }

        // Open Edit User Modal
        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');
            var phone = $(this).data('phone');
            var role = $(this).data('role');
            var balance = $(this).data('balance');
            
            $('#editUserModal input[name="id"]').val(id);
            $('#editUserModal input[name="phone_number"]').val(phone);
            $('#editUserModal select[name="role"]').val(role);
            $('#editUserModal input[name="balance"]').val(balance);
            
            $('#editUserModal').modal('show');
        });
    });
    </script>
</body>
</html>
