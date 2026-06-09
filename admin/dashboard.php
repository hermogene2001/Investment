<?php
session_start();
error_reporting(1); // Show errors (as per your original code)
require_once('../includes/db_connection.php'); // Ensure this file initializes a MySQLi connection ($conn)

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
} else {
    ?>
    <!doctype html>
    <html lang="en" class="no-js">
    <!-- Rest of your HTML head section remains unchanged -->
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="theme-color" content="#3e454c">
        
        <title>Light Up Investment | Admin Dashboard</title>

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
    </head>

    <body>
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
    <?php include('includes/leftbar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Dashboard</h2>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-primary text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql = "SELECT id FROM users where status='active'";
$query = $conn->prepare($sql);
$query->execute();
$query->store_result();
$regusers = $query->num_rows; // Get the number of rows
?>
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($regusers);?></div>
                                                    <div class="stat-panel-title text-uppercase">Reg Users</div>
                                                </div>
                                            </div>
                                            <a href="reg-users.php" class="block-anchor panel-footer">Full Detail <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-success text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql1 = "SELECT id FROM recharges WHERE status = 'pending'";
$query1 = $conn->prepare($sql1);
$query1->execute();
$query1->store_result();
$totalvehicle = $query1->num_rows; // Get the number of rows
?>
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($totalvehicle);?></div>
                                                    <div class="stat-panel-title text-uppercase">Total Recharges</div>
                                                </div>
                                            </div>
                                            <a href="manage-recharges.php" class="block-anchor panel-footer text-center">Full Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-info text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql2 = "SELECT id FROM withdrawals WHERE status= 'pending'";
$query2 = $conn->prepare($sql2);
$query2->execute();
$query2->store_result();
$bookings = $query2->num_rows; // Get the number of rows
?>
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($bookings);?></div>
                                                    <div class="stat-panel-title text-uppercase">Total Withdrawals</div>
                                                </div>
                                            </div>
                                            <a href="manage-withdrawals.php" class="block-anchor panel-footer text-center">Full Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-warning text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql3 = "SELECT id FROM products";
$query3 = $conn->prepare($sql3);
$query3->execute();
$query3->store_result();
$brands = $query3->num_rows; // Get the number of rows
?>                                                  
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($brands);?></div>
                                                    <div class="stat-panel-title text-uppercase">VIP Product</div>
                                                </div>
                                            </div>
                                            <a href="manage-brands.php" class="block-anchor panel-footer text-center">Full Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-primary text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql4 = "SELECT id FROM products_compound";
$query4 = $conn->prepare($sql4);
$query4->execute();
$query4->store_result();
$subscribers = $query4->num_rows; // Get the number of rows
?>
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($subscribers);?></div>
                                                    <div class="stat-panel-title text-uppercase">Compound Product</div>
                                                </div>
                                            </div>
                                            <a href="manage-vehicles.php" class="block-anchor panel-footer">Full Detail <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-success text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql6 = "SELECT id FROM transactions";
$query6 = $conn->prepare($sql6);
$query6->execute();
$query6->store_result();
$query = $query6->num_rows; // Get the number of rows
?>
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($query);?></div>
                                                    <div class="stat-panel-title text-uppercase">Transactions</div>
                                                </div>
                                            </div>
                                            <a href="manage-bookings.php" class="block-anchor panel-footer text-center">Full Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="panel panel-default">
                                            <div class="panel-body bk-info text-light">
                                                <div class="stat-panel text-center">
<?php 
$sql5 = "SELECT id FROM purchases WHERE status = 'active'";
$query5 = $conn->prepare($sql5);
$query5->execute();
$query5->store_result();
$testimonials = $query5->num_rows; // Get the number of rows
?>
                                                    <div class="stat-panel-number h1 "><?php echo htmlentities($testimonials);?></div>
                                                    <div class="stat-panel-title text-uppercase">Purchases</div>
                                                </div>
                                            </div>
                                            <a href="manage-purchases.php" class="block-anchor panel-footer text-center">Full Detail &nbsp; <i class="fa fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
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

	<script>
		
	window.onload = function(){
    
		// Line chart from swirlData for dashReport
		var ctx = document.getElementById("dashReport").getContext("2d");
		window.myLine = new Chart(ctx).Line(swirlData, {
			responsive: true,
			scaleShowVerticalLines: false,
			scaleBeginAtZero : true,
			multiTooltipTemplate: "<%if (label){%><%=label%>: <%}%><%= value %>",
		}); 
		
		// Pie Chart from doughutData
		var doctx = document.getElementById("chart-area3").getContext("2d");
		window.myDoughnut = new Chart(doctx).Pie(doughnutData, {responsive : true});

		// Dougnut Chart from doughnutData
		var doctx = document.getElementById("chart-area4").getContext("2d");
		window.myDoughnut = new Chart(doctx).Doughnut(doughnutData, {responsive : true});

	}
	</script>
</body>
</html>
<?php } ?>