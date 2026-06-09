<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Initialize error and message variables
$error = '';
$msg = '';

if(strlen($_SESSION['alogin']) == 0) {    
    header('location:../index.php');
    exit(); // Ensure script stops execution after redirect
} else {
    if(isset($_GET['del'])) {
        $id = $_GET['del'];
        $sql = "DELETE FROM users WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT); // Use PARAM_INT for IDs
        if($query->execute()) {
            $msg = "User data deleted successfully";
        } else {
            $error = "Error deleting user data";
        }
    }
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">
    
    <title>King Investment | Admin Manage Users</title>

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
        .action-buttons a {
            margin: 0 5px;
            color: #fff;
        }
        .action-buttons .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .action-buttons .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .action-buttons .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        /* Adjust column widths */
        .first-name-col {
            width: 100px; /* Adjust as needed */
        }
        .last-name-col {
            width: 100px; /* Adjust as needed */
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
                        <h2 class="page-title">Registered Users</h2>

                        <!-- Zero Configuration Table -->
                        <div class="panel panel-default">
                            <div class="panel-heading">Registered Users</div>
                            <div class="panel-body">
                                <?php if($error){ ?>
                                    <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div>
                                <?php } else if($msg){ ?>
                                    <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div>
                                <?php } ?>
                                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="first-name-col">First Name</th>
                                            <th class="last-name-col">Last Name</th>
                                            <th>Phone Number</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th class="first-name-col">First Name</th>
                                            <th class="last-name-col">Last Name</th>
                                            <th>Phone Number</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php 
                                        $sql = "SELECT * FROM users WHERE role != 'admin'";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                        $cnt = 1;
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) {
                                        ?>
                                        <tr>
                                            <td><?php echo htmlentities($cnt); ?></td>
                                            <td class="first-name-col"><?php echo htmlentities($result->first_name); ?></td>
                                            <td class="last-name-col"><?php echo htmlentities($result->last_name); ?></td>
                                            <td><?php echo htmlentities($result->phone_number); ?></td>
                                            <td><?php echo htmlentities($result->role); ?></td>
                                            <td><?php echo htmlentities($result->status); ?></td>
                                            <td><?php echo htmlentities($result->created_at); ?></td>
                                            <td class="action-buttons">
                                                <a href="edit_user.php?id=<?php echo htmlentities($result->id); ?>" class="btn btn-primary btn-sm">Update</a>
                                                <a href="view_user.php?id=<?php echo htmlentities($result->id); ?>" class="btn btn-success btn-sm">View</a>
                                                <a href="?del=<?php echo htmlentities($result->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                            </td>
                                        </tr>
                                        <?php $cnt = $cnt + 1; }} ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
<?php } ?>