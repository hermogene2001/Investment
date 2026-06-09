<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    // Handle form submission for creating/updating carousel slides
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $alt_text = $_POST['alt_text'];
        $slide_order = $_POST['slide_order'];
        $active = isset($_POST['active']) ? 1 : 0;

        // Handle file upload
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../dashboard/uploads/carousel/'; // Directory to store uploaded images
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true); // Create the directory if it doesn't exist
            }

            $image_name = basename($_FILES['image']['name']);
            $image_path = $upload_dir . $image_name;

            // Move the uploaded file to the desired directory
            if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                // File uploaded successfully
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Image upload error.";
        }

        if (!isset($error)) {
            if (isset($_POST['id'])) {
                // Update existing slide
                $id = $_POST['id'];
                $sql = "UPDATE carousel_slides SET title = :title, description = :description, image_name = :image_name, alt_text = :alt_text, slide_order = :slide_order, active = :active WHERE id = :id";
                $query = $dbh->prepare($sql);
                $query->bindParam(':title', $title, PDO::PARAM_STR);
                $query->bindParam(':description', $description, PDO::PARAM_STR);
                $query->bindParam(':image_name', $image_name, PDO::PARAM_STR);
                $query->bindParam(':alt_text', $alt_text, PDO::PARAM_STR);
                $query->bindParam(':slide_order', $slide_order, PDO::PARAM_INT);
                $query->bindParam(':active', $active, PDO::PARAM_INT);
                $query->bindParam(':id', $id, PDO::PARAM_INT);
                $query->execute();
                $msg = "Carousel slide updated successfully!";
            } else {
                // Insert new slide
                $sql = "INSERT INTO carousel_slides (title, description, image_name, alt_text, slide_order, active) VALUES (:title, :description, :image_name, :alt_text, :slide_order, :active)";
                $query = $dbh->prepare($sql);
                $query->bindParam(':title', $title, PDO::PARAM_STR);
                $query->bindParam(':description', $description, PDO::PARAM_STR);
                $query->bindParam(':image_name', $image_name, PDO::PARAM_STR);
                $query->bindParam(':alt_text', $alt_text, PDO::PARAM_STR);
                $query->bindParam(':slide_order', $slide_order, PDO::PARAM_INT);
                $query->bindParam(':active', $active, PDO::PARAM_INT);
                $query->execute();
                $msg = "Carousel slide created successfully!";
            }
        }
    }

    // Fetch existing slides
    $sql = "SELECT * FROM carousel_slides ORDER BY slide_order ASC";
    $query = $dbh->prepare($sql);
    $query->execute();
    $slides = $query->fetchAll(PDO::FETCH_OBJ);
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

    <title>King Investment | Admin Carousel Slides</title>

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
    <!-- Admin Style -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
            box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
        }

        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
            box-shadow: 0 1px 1px 0 rgba(0, 0, 0, .1);
        }
    </style>
</head>

<body>
    <?php include('includes/header.php'); ?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php'); ?>
        <div class="content-wrapper">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12">

                        <h2 class="page-title">Carousel Slides Management</h2>

                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Form fields</div>
                                    <div class="panel-body">
                                        <form method="post" name="carouselForm" class="form-horizontal" enctype="multipart/form-data">

                                            <?php if ($error) { ?>
                                                <div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div>
                                            <?php } else if ($msg) { ?>
                                                <div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div>
                                            <?php } ?>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Title</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="title" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Description</label>
                                                <div class="col-sm-8">
                                                    <textarea class="form-control" name="description" rows="3"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Image</label>
                                                <div class="col-sm-8">
                                                    <input type="file" class="form-control" name="image" accept="image/*" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Alt Text</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="alt_text">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Slide Order</label>
                                                <div class="col-sm-8">
                                                    <input type="number" class="form-control" name="slide_order" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Active</label>
                                                <div class="col-sm-8">
                                                    <input type="checkbox" name="active" checked>
                                                </div>
                                            </div>

                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-4">
                                                    <button class="btn btn-primary" name="submit" type="submit">Save</button>
                                                </div>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Existing Slides</div>
                                    <div class="panel-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>Image</th>
                                                    <th>Alt Text</th>
                                                    <th>Slide Order</th>
                                                    <th>Active</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($slides as $slide) { ?>
                                                    <tr>
                                                        <td><?php echo htmlentities($slide->id); ?></td>
                                                        <td><?php echo htmlentities($slide->title); ?></td>
                                                        <td><?php echo htmlentities($slide->description); ?></td>
                                                        <td>
                                                            <img src="../dashboard/uploads/carousel/<?php echo htmlentities($slide->image_name); ?>" alt="<?php echo htmlentities($slide->alt_text); ?>" style="max-width: 100px; max-height: 100px;">
                                                        </td>
                                                        <td><?php echo htmlentities($slide->alt_text); ?></td>
                                                        <td><?php echo htmlentities($slide->slide_order); ?></td>
                                                        <td><?php echo $slide->active ? 'Yes' : 'No'; ?></td>
                                                        <td>
                                                            <a href="edit_carousel.php?id=<?php echo $slide->id; ?>" class="btn btn-primary btn-xs">Edit</a>
                                                            <a href="delete_carousel.php?id=<?php echo $slide->id; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this slide?');">Delete</a>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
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

</body>

</html>