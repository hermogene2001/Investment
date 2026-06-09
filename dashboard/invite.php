<?php
session_start();
if ($_SESSION['role'] !== 'client') {
    header("Location: ../index.php");
    exit;
}

// Get the referral code from session
$referralCode = $_SESSION['referral_code'];

// Generate the referral URL with the referral code
$baseURL = "http://localhost/elite/signup.php/";
$inviteLink = $baseURL . "?referral_code=" . urlencode($referralCode);

// Get user name if available
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Investor';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referral Program | King Investment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #1e3c72;
            --secondary-color: #2a5298;
            --accent-color: #4CAF50;
            --light-gray: #f8f9fa;
            --dark-text: #343a40;
        }
        
        body {
            background-color: var(--light-gray);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 70px;
        }

        .main-container {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            margin-top: 20px;
            margin-bottom: 80px;
        }

        .referral-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .referral-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            border-bottom: none;
            padding: 20px;
            position: relative;
        }

        .card-body {
            padding: 30px;
        }

        .referral-code {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: bold;
            background-color: rgba(30, 60, 114, 0.1);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            letter-spacing: 2px;
        }

        .referral-link {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
            background-color: #f8f9fa;
            word-break: break-all;
        }

        .btn-copy {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-copy:hover {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-share {
            background-color: #4267B2;
            color: white;
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-share:hover {
            background-color: #365899;
            transform: translateY(-2px);
        }

        .btn-whatsapp {
            background-color: #25D366;
        }

        .btn-whatsapp:hover {
            background-color: #128C7E;
        }

        .btn-telegram {
            background-color: #0088cc;
        }

        .btn-telegram:hover {
            background-color: #0077b5;
        }

        .bonus-rules {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid var(--accent-color);
        }

        .bonus-rules h3 {
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .bonus-rules ul {
            padding-left: 20px;
        }

        .bonus-rules li {
            margin-bottom: 10px;
            position: relative;
        }

        .earnings-preview {
            background: linear-gradient(135deg, #f6f9fc, #eef2f7);
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }

        .back-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
            display: inline-block;
            margin-top: 20px;
        }

        .back-link:hover {
            color: var(--secondary-color);
            text-decoration: none;
        }

        .steps-container {
            margin-top: 40px;
        }

        .step-item {
            display: flex;
            margin-bottom: 25px;
        }

        .step-number {
            background-color: var(--primary-color);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .step-content {
            flex-grow: 1;
        }

        .step-title {
            font-weight: bold;
            margin-bottom: 5px;
            color: var(--primary-color);
        }

        .success-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--accent-color);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            display: none;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <?php include('nav.php'); ?>

    <div class="container main-container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="text-center mb-4">Referral Program</h2>
                
                <div class="bonus-rules">
                    <h3><i class="fas fa-gift me-2"></i>Bonus Rules</h3>
                    <ul>
                        <li>Receive <strong>6%</strong> bonus on all investments made by your direct referrals (Level 1)</li>
                        <li>Earn an additional <strong>3%</strong> bonus on investments made by your referrals' referrals (Level 2)</li>
                        <li>All bonuses are automatically credited to your balance with no limits</li>
                        <li>Withdraw your bonus earnings anytime without restrictions</li>
                    </ul>
                </div>

                <div class="referral-card">
                    <div class="card-header text-center">
                        <h3><i class="fas fa-link me-2"></i>Your Referral Link</h3>
                    </div>
                    <div class="card-body text-center">
                        <p class="mb-2">Your personal invitation code:</p>
                        <div class="referral-code"><?php echo $referralCode; ?></div>
                        
                        <p class="mb-2">Your shareable link:</p>
                        <div class="referral-link">
                            <a href="<?php echo $inviteLink; ?>" id="invite-link" target="_blank"><?php echo $inviteLink; ?></a>
                        </div>
                        
                        <div class="d-grid gap-2 col-md-8 mx-auto mb-4">
                            <button id="copyButton" class="btn btn-copy">
                                <i class="fas fa-copy me-2"></i> Copy Referral Link
                            </button>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <p class="mb-3">Share with friends via:</p>
                            </div>
                            <div class="col-4">
                                <button class="btn btn-share w-100" onclick="shareOnFacebook()">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                            </div>
                            <div class="col-4">
                                <button class="btn btn-share btn-whatsapp w-100" onclick="shareOnWhatsApp()">
                                    <i class="fab fa-whatsapp"></i>
                                </button>
                            </div>
                            <div class="col-4">
                                <button class="btn btn-share btn-telegram w-100" onclick="shareOnTelegram()">
                                    <i class="fab fa-telegram-plane"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="steps-container">
                    <h4 class="mb-4 text-center">How It Works</h4>
                    
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <div class="step-title">Share Your Link</div>
                            <p>Share your unique referral link with friends, family, and your network.</p>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <div class="step-title">They Invest</div>
                            <p>When someone signs up and invests using your link, they become your referral.</p>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <div class="step-title">Earn Bonuses</div>
                            <p>Receive bonuses automatically when your referrals make investments.</p>
                        </div>
                    </div>
                </div>

                <div class="earnings-preview">
                    <h5 class="text-center mb-3">Potential Earnings Example</h5>
                    <p class="text-center">If 5 direct referrals invest $1,000 each, you earn: $300</p>
                    <p class="text-center">If each of them refers 2 more people who invest $1,000 each, you earn an additional: $300</p>
                    <p class="text-center"><strong>Total potential earnings: $600</strong></p>
                </div>

                <div class="text-center">
                    <a href="client_dashboard.php" class="back-link">
                        <i class="fas fa-arrow-left me-2"></i> Return to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div id="successToast" class="success-toast">
        <i class="fas fa-check-circle me-2"></i> Referral link copied successfully!
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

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
            
            // Show toast instead of alert
            var toast = document.getElementById("successToast");
            toast.style.display = "block";
            
            // Hide toast after 3 seconds
            setTimeout(function() {
                toast.style.display = "none";
            }, 3000);
        });
        
        // Social sharing functions
        function shareOnFacebook() {
            var url = encodeURIComponent(document.getElementById("invite-link").href);
            var shareUrl = "https://www.facebook.com/sharer/sharer.php?u=" + url;
            window.open(shareUrl, "_blank", "width=600,height=400");
        }
        
        function shareOnWhatsApp() {
            var text = "Join King Investment using my referral link: ";
            var url = document.getElementById("invite-link").href;
            var shareUrl = "https://api.whatsapp.com/send?text=" + encodeURIComponent(text + url);
            window.open(shareUrl, "_blank");
        }
        
        function shareOnTelegram() {
            var text = "Join King Investment using my referral link: ";
            var url = document.getElementById("invite-link").href;
            var shareUrl = "https://t.me/share/url?url=" + encodeURIComponent(url) + "&text=" + encodeURIComponent(text);
            window.open(shareUrl, "_blank");
        }
    </script>
</body>
</html>