<?php
session_start();
// Use error reporting appropriate for production
error_reporting(E_ALL);
ini_set('display_errors', 0); // Disable display of errors in production
include('includes/config.php');

// Strict login check with better security
if (empty($_SESSION['alogin'])) {
    header('Location: index.php');
    exit();
}

// Initialize variables with default values
$error = '';
$msg = '';
$slide = null;

try {
    // Validate and sanitize input
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if (!$id) {
        throw new Exception("Invalid slide ID");
    }

    // Fetch the carousel slide data
    $sql = "SELECT * FROM carousel_slides WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $slide = $query->fetch(PDO::FETCH_OBJ);

    if (!$slide) {
        throw new Exception("Slide not found");
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Sanitize and validate input
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $alt_text = trim($_POST['alt_text'] ?? '');
        $slide_order = filter_input(INPUT_POST, 'slide_order', FILTER_VALIDATE_INT);
        $active = isset($_POST['active']) ? 1 : 0;

        // Validate required fields
        if (empty($title) || $slide_order === false) {
            throw new Exception("Title and slide order are required");
        }

        // Handle file upload
        $image_name = $slide->image_name; // Default to existing image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../dashboard/uploads/carousel/';
            
            // Ensure upload directory exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate a unique filename to prevent overwriting
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('slide_', true) . '.' . $file_extension;
            $image_path = $upload_dir . $image_name;

            // Validate file type and size
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_file_size = 5 * 1024 * 1024; // 5MB

            if (!in_array($_FILES['image']['type'], $allowed_types)) {
                throw new Exception("Invalid image type. Only JPEG, PNG, GIF, and WebP are allowed.");
            }

            if ($_FILES['image']['size'] > $max_file_size) {
                throw new Exception("Image size exceeds 5MB limit.");
            }

            // Move uploaded file with better error handling
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                throw new Exception("Failed to upload image");
            }

            // Delete the old image if it exists
            if ($slide->image_name && file_exists($upload_dir . $slide->image_name)) {
                unlink($upload_dir . $slide->image_name);
            }
        }

        // Prepare and execute update query
        $sql = "UPDATE carousel_slides SET 
                title = :title, 
                description = :description, 
                image_name = :image_name, 
                alt_text = :alt_text, 
                slide_order = :slide_order, 
                active = :active 
                WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':title', $title, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->bindParam(':image_name', $image_name, PDO::PARAM_STR);
        $query->bindParam(':alt_text', $alt_text, PDO::PARAM_STR);
        $query->bindParam(':slide_order', $slide_order, PDO::PARAM_INT);
        $query->bindParam(':active', $active, PDO::PARAM_INT);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($query->execute()) {
            $msg = "Carousel slide updated successfully!";
        } else {
            throw new Exception("Error updating carousel slide");
        }
    }
} catch (Exception $e) {
    // Log the error for admin review
    error_log($e->getMessage());
    $error = $e->getMessage();
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <!-- Existing head content with added security headers -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';">
    <title>King Investment | Edit Carousel Slide</title>
    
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
            margin: 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }

        .succWrap {
            padding: 10px;
            margin: 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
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
                        <h2 class="page-title">Edit Carousel Slide</h2>

                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Edit Carousel Slide</div>
                                    <div class="panel-body">
                                        <?php if ($error): ?>
                                            <div class="errorWrap">
                                                <strong>ERROR</strong>: <?php echo htmlspecialchars($error); ?>
                                            </div>
                                        <?php elseif ($msg): ?>
                                            <div class="succWrap">
                                                <strong>SUCCESS</strong>: <?php echo htmlspecialchars($msg); ?>
                                            </div>
                                        <?php endif; ?>

                                        <form method="post" class="form-horizontal" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Title</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="title" 
                                                           value="<?php echo htmlspecialchars($slide->title); ?>" 
                                                           required maxlength="255">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Description</label>
                                                <div class="col-sm-8">
                                                    <textarea class="form-control" name="description" 
                                                              rows="3" maxlength="500"><?php echo htmlspecialchars($slide->description); ?></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Image</label>
                                                <div class="col-sm-8">
                                                    <input type="file" class="form-control" name="image" 
                                                           accept="image/jpeg,image/png,image/gif,image/webp">
                                                    <small class="text-muted">Max file size: 5MB. Allowed types: JPEG, PNG, GIF, WebP</small>
                                                    <?php if ($slide->image_name): ?>
                                                        <div class="mt-2">
                                                            <img src="../dashboard/uploads/carousel/<?php echo htmlspecialchars($slide->image_name); ?>" 
                                                                 alt="Current Image" style="max-width: 200px;">
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Alt Text</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="alt_text" 
                                                           value="<?php echo htmlspecialchars($slide->alt_text); ?>"
                                                           maxlength="255">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Slide Order</label>
                                                <div class="col-sm-8">
                                                    <input type="number" class="form-control" name="slide_order" 
                                                           value="<?php echo htmlspecialchars($slide->slide_order); ?>" 
                                                           required min="1" max="100">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Active</label>
                                                <div class="col-sm-8">
                                                    <input type="checkbox" name="active" 
                                                           <?php echo $slide->active ? 'checked' : ''; ?>>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-4">
                                                    <button type="submit" class="btn btn-primary" name="submit">Update Slide</button>
                                                    <a href="manage_carousel.php" class="btn btn-default">Cancel</a>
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
</body>
</html>