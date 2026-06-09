<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Check if the user is logged in
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit();
}

// Check if the ID is provided in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure the ID is an integer

    // Fetch the slide data to get the image name
    $sql = "SELECT image_name FROM carousel_slides WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $slide = $query->fetch(PDO::FETCH_OBJ);

    if ($slide) {
        // Delete the image file from the server
        $image_path = '../dashboard/uploads/carousel/' . $slide->image_name;
        if (file_exists($image_path)) {
            unlink($image_path); // Delete the image file
        }

        // Delete the slide from the database
        $delete_sql = "DELETE FROM carousel_slides WHERE id = :id";
        $delete_query = $dbh->prepare($delete_sql);
        $delete_query->bindParam(':id', $id, PDO::PARAM_INT);
        $delete_query->execute();

        // Set success message
        $_SESSION['msg'] = "Carousel slide deleted successfully!";
    } else {
        // Set error message if slide not found
        $_SESSION['error'] = "Carousel slide not found.";
    }
} else {
    // Set error message if ID is not provided
    $_SESSION['error'] = "Invalid request.";
}

// Redirect back to the carousel management page
header('location:carousel.php');
exit();
?>