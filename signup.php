<?php
// Pre-fill the invitation code from the URL if available
$referralCode = isset($_GET['referral_code']) ? $_GET['referral_code'] : '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Page</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-center h-100">
        <div class="card">
            <div class="card-header text-center">
                <h3><i class="fas fa-user-plus"></i> Join King Investment</h3>
                <p class="text-light">Unlock the power of smart investment!</p>
            </div>
            <div class="card-body">
                <form method="POST" action="auth/register.php" id="signupForm">
                    <div class="form-group">
                        <label for="signupName" class="text-light">Name</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" class="form-control" id="signupName" name="name" placeholder="Enter your name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="signupPhone" class="text-light">Phone Number</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="tel" class="form-control" id="signupPhone" name="phone_number" placeholder="Enter your phone number" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="signupInvitationCode" class="text-light">Invitation Code</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-ticket-alt"></i></span>
                            </div>
                            <input type="text" class="form-control" id="signupInvitationCode" name="invitation_code" value="<?php echo htmlspecialchars($referralCode); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="signupPassword" class="text-light">Password</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" class="form-control" id="signupPassword" name="password" placeholder="Create a password" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="signupConfirmPassword" class="text-light">Confirm Password</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" class="form-control" id="signupConfirmPassword" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn float-right login_btn">Signup</button>
                    </div>
                </form>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-center links">
                    Already have an account? <a href="index.php">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>