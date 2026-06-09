<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin']) == 0) {	
    header('location:index.php');
} else {
    // Code for adding a product
    if(isset($_POST['submit'])) {
        $name = $_POST['name'];
        $cycle = $_POST['cycle'];
        $price = $_POST['price'];
        $profit_rate = $_POST['profit_rate'];
        $min_withdraw = $_POST['min_withdraw'];
        $referral_level1_percentage = $_POST['referral_level1_percentage'];
        $referral_level2_percentage = $_POST['referral_level2_percentage'];
        $status = $_POST['status'];

        // Calculate daily earning
        $daily_earning = ($price * $profit_rate) / 100;

        // Handle image upload
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "uploads/"; // Directory where the image will be saved
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true); // Create the directory if it doesn't exist
            }
            $target_file = $target_dir . basename($_FILES['image']['name']);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Check if the file is an actual image
            $check = getimagesize($_FILES['image']['tmp_name']);
            if ($check !== false) {
                // Check file size (max 5MB)
                if ($_FILES['image']['size'] <= 5000000) {
                    // Allow certain file formats
                    if ($imageFileType == "jpg" || $imageFileType == "jpeg" || $imageFileType == "png" || $imageFileType == "gif") {
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                            $image = $target_file; // Save the file path to the database
                        } else {
                            $error = "Sorry, there was an error uploading your file.";
                        }
                    } else {
                        $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                    }
                } else {
                    $error = "Sorry, your file is too large. Max size is 5MB.";
                }
            } else {
                $error = "File is not an image.";
            }
        } else {
            $error = "Please upload an image.";
        }

        if (!isset($error)) {
            $sql = "INSERT INTO products (name, image, daily_earning, cycle, price, profit_rate, min_withdraw, referral_level1_percentage, referral_level2_percentage, status) 
                    VALUES (:name, :image, :daily_earning, :cycle, :price, :profit_rate, :min_withdraw, :referral_level1_percentage, :referral_level2_percentage, :status)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':name', $name, PDO::PARAM_STR);
            $query->bindParam(':image', $image, PDO::PARAM_STR);
            $query->bindParam(':daily_earning', $daily_earning, PDO::PARAM_STR);
            $query->bindParam(':cycle', $cycle, PDO::PARAM_INT);
            $query->bindParam(':price', $price, PDO::PARAM_STR);
            $query->bindParam(':profit_rate', $profit_rate, PDO::PARAM_INT);
            $query->bindParam(':min_withdraw', $min_withdraw, PDO::PARAM_STR);
            $query->bindParam(':referral_level1_percentage', $referral_level1_percentage, PDO::PARAM_STR);
            $query->bindParam(':referral_level2_percentage', $referral_level2_percentage, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_STR);
            $query->execute();
            $lastInsertId = $dbh->lastInsertId();

            if($lastInsertId) {
                $msg = "Product created successfully";
            } else {
                $error = "Something went wrong. Please try again";
            }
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
    
    <title>King Up Investment | Admin Create Product</title>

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
                        <h2 class="page-title">Create Product</h2>

                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Form fields</div>
                                    <div class="panel-body">
                                        <form method="post" name="createProduct" class="form-horizontal" enctype="multipart/form-data">
                                            <?php if($error){ ?>
                                                <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div>
                                            <?php } else if($msg){ ?>
                                                <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div>
                                            <?php } ?>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Product Name</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="name" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Product Image</label>
                                                <div class="col-sm-8">
                                                    <input type="file" class="form-control" name="image" accept="image/*" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Price</label>
                                                <div class="col-sm-8">
                                                    <input type="number" step="0.01" class="form-control" name="price" id="price" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Profit Rate (%)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" class="form-control" name="profit_rate" id="profit_rate" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Daily Earning</label>
                                                <div class="col-sm-8">
                                                    <input type="number" step="0.01" class="form-control" name="daily_earning" id="daily_earning" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Cycle (Days)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" class="form-control" name="cycle" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Minimum Withdraw</label>
                                                <div class="col-sm-8">
                                                    <input type="number" step="0.01" class="form-control" name="min_withdraw" value="3000.00" readonly required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Referral Level 1 Percentage</label>
                                                <div class="col-sm-8">
                                                    <input type="number" step="0.06" class="form-control" name="referral_level1_percentage" value="6.00" readonly required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Referral Level 2 Percentage</label>
                                                <div class="col-sm-8">
                                                    <input type="number" step="0.03" class="form-control" name="referral_level2_percentage" value="3.00" readonly required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Status</label>
                                                <div class="col-sm-8">
                                                    <select class="form-control" name="status" required readonly>
                                                        <option value="active">Active</option>
                                                        <!-- <option value="inactive">Inactive</option> -->
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-4">
                                                    <button class="btn btn-primary" name="submit" type="submit">Submit</button>
                                                </div>
                                            </div>
                                        </form>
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
        // Calculate daily earning dynamically
        document.getElementById('price').addEventListener('input', calculateDailyEarning);
        document.getElementById('profit_rate').addEventListener('input', calculateDailyEarning);

        function calculateDailyEarning() {
            const price = parseFloat(document.getElementById('price').value) || 0;
            const profitRate = parseFloat(document.getElementById('profit_rate').value) || 0;
            const dailyEarning = (price * profitRate) / 100;
            document.getElementById('daily_earning').value = dailyEarning.toFixed(2);
        }
    </script>
</body>
</html>
<?php } ?>