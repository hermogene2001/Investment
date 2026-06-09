<?php
session_start();
if ($_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}
$referralCode = $_SESSION['referral_code'];

// Create a referral link (assuming the invitation link is shared via a URL)
$baseURL = "https://alpha-investment.org/views/register.php"; // Replace with your actual registration page URL
$inviteLink = $baseURL . "?referral_code=" . urlencode($referralCode);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Added viewport meta tag -->
    <title>Your Invitation Code</title>

    <!-- Bootstrap CSS (CDN via jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for icons (CDN via jsDelivr) -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.2/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #003f3c;
        }
        .card {
            max-width: 90%; /* Change to percentage for responsiveness */
            margin: 20px auto; /* Adjust margin for better spacing */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
        .card-header {
            background-color: #28a745;
            color: white;
        }
        .card-body {
            padding: 1.5rem; /* Slightly reduced padding */
            text-align: center;
        }
        .referral-code {
            font-size: 1.5rem;
            color: #007bff;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .share-message {
            font-size: 1rem;
            color: #343a40;
        }
        .container {
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f8f9fa;
            margin-bottom: 70px;
        }
        .back-link {
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .copy-button {
            margin-top: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container mt-3">
        <h2 class="text-center text-dark">Bonus Rules</h2>
        <p class="text-center text-dark">
           <li>Level 1 subordinates to invest and you will receive a bonus of 10% of the investment amount.</li> 
           <li>Level 2 subordinates to invest and you will receive a bonus of 7% of the investment amount.</li>  
            After the subordinate invests, the bonus will automatically enter the balance; there is no limit, and you can withdraw it at any time.
        </p>

        <div class="card">
            <div class="card-header text-center">
                <h3>Your Invitation Code</h3>
            </div>
            <div class="card-body">
                <div class="referral-code"><?php echo $referralCode; ?></div>
                <div class="share-message">
                    Share this code with others to invite them to join!
                </div>
                <!-- Display the invite link -->
                <div class="share-message">
                    Your shareable link: 
                    <a href="<?php echo $inviteLink; ?>" id="invite-link" target="_blank"><?php echo $inviteLink; ?></a>
                </div>
                <button id="copyButton" class="btn btn-primary copy-button"><i class="fas fa-copy"></i> Copy Link</button>
                <div class="already-account mt-3">
                    <a href="client_dashboard.php" class="back-link">Go to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-bottom ">
        <div class="container-fluid">
            <div class="row w-100 text-center">
                <div class="col-3">
                    <a href="client_dashboard.php" class="btn btn-lg w-100">
                        <i class="fas fa-box"></i>
                        <span class="d-none d-lg-inline"> Products</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="purchased.php" class="btn btn-lg w-100">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="d-none d-lg-inline"> Purchased</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="invite.php" class="btn btn-lg w-100">
                        <i class="fas fa-user-friends"></i>
                        <span class="d-none d-lg-inline"> Invite Friend</span>
                    </a>
                </div>
                <div class="col-3">
                    <a href="account.php" class="btn btn-lg w-100">
                        <i class="fas fa-user-circle"></i>
                        <span class="d-none d-lg-inline"> My Account</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS Bundle (CDN via jsDelivr) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Copy Referral Link Script -->
    <script>
        document.getElementById("copyButton").addEventListener("click", function() {
            var copyText = document.getElementById("invite-link").href;
            var tempInput = document.createElement("input");
            document.body.appendChild(tempInput);
            tempInput.value = copyText;
            tempInput.select();
            tempInput.setSelectionRange(0, 99999); // For mobile devices
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            alert("Referral link copied: " + copyText);
        });
    </script>
</body>
</html>
