<?php
session_start();
if ($_SESSION['role'] !== 'client') {
    header("Location: ../index.php");
    exit;
}
// Include your database connection
include('../includes/db_connection.php');

// Fetch data from the database
$sql = "SELECT * FROM about_page";
$result = $conn->query($sql);
$aboutData = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Roboto:300,400,500,700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .about-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
        }
        .about-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .about-section p {
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .about-section .btn {
            font-size: 1.1rem;
            padding: 10px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .about-section .btn-primary {
            background-color: #ff6b6b;
            border: none;
        }
        .about-section .btn-primary:hover {
            background-color: #ff4757;
            transform: translateY(-3px);
        }
        .about-section .icon {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #ff6b6b;
        }
        .about-section .card {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .about-section .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .about-section .card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .about-section .card p {
            font-size: 1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <?php include 'nav.php'; ?>
    <!-- About Section -->
    <section class="about-section text-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h1>About Us</h1>
                    <?php if ($aboutData): ?>
                        <p><?php echo htmlspecialchars($aboutData['content']); ?></p>
                    <?php else: ?>
                        <p>No content found.</p>
                    <?php endif; ?>
                    <!--<a href="#features" class="btn btn-primary">Learn More</a>-->
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
<!--    <section id="features" class="py-5 bg-light">-->
<!--        <div class="container">-->
<!--            <div class="row">-->
<!--                <div class="col-lg-4 mb-4">-->
<!--                    <div class="card text-center">-->
<!--                        <div class="icon">-->
<!--                            <i class="fas fa-lightbulb"></i>-->
<!--                        </div>-->
<!--                        <h3>Innovative Solutions</h3>-->
<!--                        <p>We provide cutting-edge solutions tailored to your needs, ensuring maximum efficiency and growth.</p>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-4 mb-4">-->
<!--                    <div class="card text-center">-->
<!--                        <div class="icon">-->
<!--                            <i class="fas fa-users"></i>-->
<!--                        </div>-->
<!--                        <h3>Expert Team</h3>-->
<!--                        <p>Our team of experts is dedicated to delivering high-quality results and exceptional customer service.</p>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-4 mb-4">-->
<!--                    <div class="card text-center">-->
<!--                        <div class="icon">-->
<!--                            <i class="fas fa-chart-line"></i>-->
<!--                        </div>-->
<!--                        <h3>Proven Results</h3>-->
<!--                        <p>We have a track record of success, helping businesses achieve their goals and exceed expectations.</p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </section>-->
<?php // include 'footer.php'; ?>
    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>