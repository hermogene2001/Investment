<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php"); // Redirect to login page if not logged in
    exit();
}

// Include your database connection
include('../includes/db_connection.php');

// Validate database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $user_id = $_SESSION['user_id'];
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';

    // Validate inputs
    $errors = [];
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address";
    if (empty($phone_number)) $errors[] = "Phone number is required";

    if (empty($errors)) {
        // Prepare update statement
        $update_sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone_number = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssssi", $first_name, $last_name, $email, $phone_number, $user_id);
        
        if ($update_stmt->execute()) {
            $_SESSION['success_message'] = "Profile updated successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to update profile. Please try again.";
        }
        $update_stmt->close();
        
        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Fetch user information from the database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Check if carousel_slides table exists before querying it
$carousel_result = null;
$table_exists = false;

$check_table_sql = "SHOW TABLES LIKE 'carousel_slides'";
$table_check_result = $conn->query($check_table_sql);
if ($table_check_result && $table_check_result->num_rows > 0) {
    $table_exists = true;
    // Fetch carousel data from database only if table exists
    $carousel_sql = "SELECT * FROM carousel_slides WHERE active = 1 ORDER BY slide_order ASC";
    $carousel_result = $conn->query($carousel_sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - King Investment</title>
     <!-- jQuery -->
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        body {
            padding-top: 70px;
            background-color: #f4f6f9;
        }

        .carousel-item img {
            height: 400px;
            object-fit: cover;
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            font-size: 2rem;
            color: #007bff;
        }

        .user-details {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .edit-profile-btn {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        .footer {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 20px 0;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include 'nav.php'; ?>

    <!-- Carousel Section -->
    <div id="welcomeCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php 
            if ($table_exists && $carousel_result && $carousel_result->num_rows > 0) {
                // Display carousel slides from database
                $active = true;
                while($slide = $carousel_result->fetch_assoc()) {
                    // Construct the full image path dynamically
                    $image_path = 'uploads/carousel/' . htmlspecialchars($slide['image_name']);
                    ?>
                    <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                        <img src="<?php echo $image_path; ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($slide['alt_text']); ?>">
                        <div class="carousel-caption d-none d-md-block">
                            <h5><?php echo htmlspecialchars($slide['title']); ?></h5>
                            <p><?php echo htmlspecialchars($slide['description']); ?></p>
                        </div>
                    </div>
                    <?php
                    $active = false;
                }
            } else {
                // Fallback to static carousel items if table doesn't exist or is empty
                ?>
                <div class="carousel-item active">
                    <img src="images/invest1.jpg" class="d-block w-100" alt="Slide 1">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Welcome to King Investment</h5>
                        <p>Your trusted partner in smart investments.</p>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Main Content Section -->
    <div class="container my-5">
        <div class="row">
            <div class="col-md-8">
                <h2>Welcome to King Investment</h2>
                <p class="lead">
                    At King Investment, we are committed to helping you achieve your financial goals through smart and secure investment plans. Whether you're a beginner or an experienced investor, we have the right tools and resources for you.
                </p>
                <a href="services.php" class="btn btn-primary">Explore Our Services</a>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="about.php" class="text-decoration-none">About Us</a></li>
                            <li><a href="#products" class="text-decoration-none">Our Services</a></li>
                            <li><a href="contact.php" class="text-decoration-none">Contact Us</a></li>
                            <li><a href="https://wa.me/250788912775" class="text-decoration-none">Online Services</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <section id="quick-actions" class="container my-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center p-4">
                    <i class="fas fa-wallet card-icon"></i>
                    <h3>Add Funds</h3>
                    <p>Deposit money into your account to start investing.</p>
                    <a href="recharge.php" class="btn btn-primary">Add Funds</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center p-4">
                    <i class="fas fa-chart-line card-icon"></i>
                    <h3>Invest Now</h3>
                    <p>Explore investment plans and start growing your wealth.</p>
                    <a href="#products" class="btn btn-primary">Invest Now</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center p-4">
                    <i class="fas fa-history card-icon"></i>
                    <h3>Transaction History</h3>
                    <p>View your past transactions and investment history.</p>
                    <a href="transaction_history.php" class="btn btn-primary">View History</a>
                </div>
            </div>
        </div>
    </section>

    <!-- User Details Section -->
    <section id="user-details" class="container my-5">
        <div class="user-details p-4">
            <button class="btn btn-outline-primary edit-profile-btn" onclick="openEditProfileModal()">
                <i class="fas fa-edit"></i> Edit Profile
            </button>
            <h2>Welcome, <span id="username"><?php echo htmlspecialchars($user['first_name']); ?></span></h2>
            <p>Email: <span id="user-email"><?php echo htmlspecialchars($user['email']); ?></span></p>
            <p>Phone Number: <span id="user-phone"><?php echo htmlspecialchars($user['phone_number']); ?></span></p>
            <p>Account Balance: RWF <span id="user-balance"><?php echo number_format($user['balance'], 2); ?></span></p>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products">
        <?php include 'view_products.php'; ?>
    </section>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <?php 
                        // Display any errors from the previous submission
                        if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p><?php echo htmlspecialchars($error); ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php 
                        // Display success or error messages from session
                        if (isset($_SESSION['success_message'])): ?>
                            <div class="alert alert-success">
                                <?php 
                                echo htmlspecialchars($_SESSION['success_message']); 
                                unset($_SESSION['success_message']);
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php 
                        if (isset($_SESSION['error_message'])): ?>
                            <div class="alert alert-danger">
                                <?php 
                                echo htmlspecialchars($_SESSION['error_message']); 
                                unset($_SESSION['error_message']);
                                ?>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone_number" name="phone_number" 
                                   value="<?php echo htmlspecialchars($user['phone_number']); ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Function to open edit profile modal
    function openEditProfileModal() {
        var editProfileModal = new bootstrap.Modal(document.getElementById('editProfileModal'));
        editProfileModal.show();
    }

    // Add an edit profile button in the user details section
    document.addEventListener('DOMContentLoaded', function() {
        var userDetailsSection = document.getElementById('user-details');
        if (userDetailsSection) {
            var editButton = document.createElement('button');
            editButton.className = 'btn btn-outline-primary mt-3';
            editButton.innerHTML = 'Edit Profile';
            editButton.onclick = openEditProfileModal;
            userDetailsSection.appendChild(editButton);
        }
    });
</script>