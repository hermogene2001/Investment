<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../index.php");
    exit;
}

// Database connection
require_once('../includes/db_connection.php');

// Fetch the logged-in user's ID and data
$userId = $_SESSION['user_id'];

// Get user info
$userSql = "SELECT first_name, last_name, phone_number, created_at, balance FROM users WHERE id = ?";
$userStmt = $conn->prepare($userSql);
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();
$userData = $userResult->fetch_assoc();

// Fetch user's referral code
$refCodeSql = "SELECT referral_code FROM users WHERE id = ?";
$refCodeStmt = $conn->prepare($refCodeSql);
$refCodeStmt->bind_param("i", $userId);
$refCodeStmt->execute();
$refResult = $refCodeStmt->get_result();
$refData = $refResult->fetch_assoc();
$referralCode = $refData['referral_code'] ?? 'N/A';

// Fetch all users who were referred by this user
$sql = "SELECT id, first_name, last_name, phone_number, created_at, balance FROM users WHERE invitation_code = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Store the team members in an array
$teamMembers = [];
while ($row = $result->fetch_assoc()) {
    $teamMembers[] = $row;
}

// Count total team members
$teamCount = count($teamMembers);

// Calculate total team balance
$totalTeamBalance = 0;
foreach ($teamMembers as $member) {
    $totalTeamBalance += $member['balance'];
}

// Close statement and database connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Team | DeltaOneInvestment</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #3b82f6;
            --accent-color: #60a5fa;
            --text-color: #374151;
            --background-light: #f3f4f6;
            --card-bg: #ffffff;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --border-radius: 16px;
            --box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: var(--background-light);
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .page-header {
            background: linear-gradient(120deg, var(--primary-color), var(--secondary-color));
            color: white;
            margin-top: 65px;
            padding: 40px 0 100px;
            margin-bottom: -60px;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .page-header::after {
            content: "";
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 24px;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .card-icon {
            background: linear-gradient(120deg, var(--secondary-color), var(--accent-color));
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .card-icon i {
            font-size: 24px;
            color: white;
        }

        .card-label {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 4px;
        }

        .card-subtext {
            font-size: 0.85rem;
            color: #9ca3af;
        }

        .referral-section {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .referral-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
        }

        .referral-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .referral-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            color: var(--secondary-color);
        }

        .referral-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 16px;
        }

        .referral-description {
            max-width: 600px;
            margin-bottom: 24px;
            color: #4b5563;
        }

        .referral-code {
            background-color: #f3f4f6;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 1px;
            color: var(--primary-color);
            margin-bottom: 16px;
            position: relative;
            display: inline-block;
        }

        .copy-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 8px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .copy-btn:hover {
            background-color: var(--primary-color);
        }

        .copy-btn i {
            font-size: 16px;
        }

        .referral-benefits {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background-color: #f9fafb;
            border-radius: 12px;
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(96, 165, 250, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary-color);
        }

        .benefit-text {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--secondary-color);
        }

        .team-container {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            margin-bottom: 50px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        .member-card {
            background-color: #f9fafb;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .member-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .member-header {
            background: linear-gradient(120deg, var(--secondary-color), var(--accent-color));
            padding: 20px;
            color: white;
            position: relative;
        }

        .member-avatar {
            width: 60px;
            height: 60px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .member-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .member-joined {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .member-details {
            padding: 20px;
        }

        .member-detail {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            color: #4b5563;
        }

        .member-detail i {
            color: var(--secondary-color);
            font-size: 0.9rem;
            width: 20px;
        }

        .member-detail-label {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .member-detail-value {
            font-weight: 500;
            flex-grow: 1;
            text-align: right;
        }

        .no-members {
            padding: 40px;
            text-align: center;
            background-color: #f9fafb;
            border-radius: 16px;
        }

        .no-members i {
            font-size: 3rem;
            color: #d1d5db;
            margin-bottom: 16px;
        }

        .no-members h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 8px;
        }

        .no-members p {
            color: #6b7280;
            max-width: 400px;
            margin: 0 auto 20px;
        }

        .invite-btn {
            background: linear-gradient(120deg, var(--secondary-color), var(--accent-color));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .invite-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            color: white;
        }

        /* Loading/Shimmer Effect */
        .shimmer {
            background: #f6f7f8;
            background-image: linear-gradient(to right, #f6f7f8 0%, #edeef1 20%, #f6f7f8 40%, #f6f7f8 100%);
            background-repeat: no-repeat;
            background-size: 800px 104px;
            display: inline-block;
            position: relative;
            animation-duration: 1.5s;
            animation-fill-mode: forwards;
            animation-iteration-count: infinite;
            animation-name: shimmer;
            animation-timing-function: linear;
        }

        @keyframes shimmer {
            0% {
                background-position: -468px 0;
            }
            100% {
                background-position: 468px 0;
            }
        }

        @media (max-width: 992px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .team-grid {
                grid-template-columns: 1fr;
            }
            
            .referral-benefits {
                flex-direction: column;
                align-items: center;
            }
            
            .benefit-item {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 30px 0 80px;
            }
            
            .main-container {
                padding: 0 15px;
            }
            
            .referral-code {
                font-size: 1.2rem;
                padding: 12px 50px 12px 12px;
            }
            
            .referral-section,
            .team-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<?php include('nav.php'); ?>

<!-- Page Header -->
<div class="page-header">
    <div class="main-container header-content">
        <h1 class="page-title">My Team</h1>
        <p>Build your network and earn additional benefits</p>
    </div>
</div>

<!-- Main Content -->
<div class="main-container" style="margin-top: -60px;">
    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-label">Team Size</div>
            <div class="card-value"><?php echo $teamCount; ?></div>
            <div class="card-subtext">Total members</div>
        </div>
        
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="card-label">Member Since</div>
            <div class="card-value"><?php echo date('M Y', strtotime($userData['created_at'])); ?></div>
            <div class="card-subtext"><?php echo date('d F Y', strtotime($userData['created_at'])); ?></div>
        </div>
        
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="card-label">Team Balance</div>
            <div class="card-value"><?php echo number_format($totalTeamBalance, 0); ?> RWF</div>
            <div class="card-subtext">Combined investments</div>
        </div>
    </div>
    
    <!-- Referral Section -->
    <div class="referral-section">
        <div class="referral-content">
            <i class="fas fa-link referral-icon"></i>
            <h2 class="referral-title">Invite Friends & Family</h2>
            <p class="referral-description">Share your unique referral code with friends and family. When they join using your code, you'll both receive special benefits.</p>
            
            <div class="referral-code">
                <?php echo $referralCode; ?>
                <button class="copy-btn" onclick="copyReferralCode()">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
            
            <div class="referral-benefits">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <div class="benefit-text">Earn bonus on referrals</div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="benefit-text">Special commission rates</div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="benefit-text">Grow your network</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Team Members -->
    <div class="team-container">
        <h2 class="section-title"><i class="fas fa-user-friends"></i> Team Members</h2>
        
        <?php if (!empty($teamMembers)): ?>
            <div class="team-grid">
                <?php foreach ($teamMembers as $member): ?>
                    <div class="member-card">
                        <div class="member-header">
                            <div class="member-avatar">
                                <?php echo strtoupper(substr($member['first_name'], 0, 1)); ?>
                            </div>
                            <div class="member-name"><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></div>
                            <div class="member-joined">Joined <?php echo date('d M Y', strtotime($member['created_at'])); ?></div>
                        </div>
                        <div class="member-details">
                            <div class="member-detail">
                                <i class="fas fa-phone"></i>
                                <span class="member-detail-label">Phone:</span>
                                <span class="member-detail-value"><?php echo htmlspecialchars($member['phone_number']); ?></span>
                            </div>
                            <div class="member-detail">
                                <i class="fas fa-calendar-check"></i>
                                <span class="member-detail-label">Member for:</span>
                                <span class="member-detail-value">
                                    <?php 
                                    $joinedDate = new DateTime($member['created_at']);
                                    $now = new DateTime();
                                    $interval = $joinedDate->diff($now);
                                    if ($interval->y > 0) {
                                        echo $interval->y . ' year' . ($interval->y > 1 ? 's' : '');
                                    } else if ($interval->m > 0) {
                                        echo $interval->m . ' month' . ($interval->m > 1 ? 's' : '');
                                    } else {
                                        echo $interval->d . ' day' . ($interval->d > 1 ? 's' : '');
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="member-detail">
                                <i class="fas fa-wallet"></i>
                                <span class="member-detail-label">Balance:</span>
                                <span class="member-detail-value"><?php echo number_format($member['balance'], 0); ?> RWF</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-members">
                <i class="fas fa-users-slash"></i>
                <h3>No Team Members Yet</h3>
                <p>Start building your team by sharing your referral code with friends and family.</p>
                <a href="invite.php" class="invite-btn" onclick="showShareOptions()">
                    <i class="fas fa-user-plus"></i>
                    Invite People
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<?php include('footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function copyReferralCode() {
        const referralCode = "<?php echo $referralCode; ?>";
        navigator.clipboard.writeText(referralCode).then(function() {
            alert("Referral code copied to clipboard!");
        }, function() {
            alert("Failed to copy referral code.");
        });
    }
    
    function showShareOptions() {
        const referralCode = "<?php echo $referralCode; ?>";
        const shareText = `Join me on King Investment! Use my referral code: ${referralCode}`;
        
        if (navigator.share) {
            navigator.share({
                title: 'King Investment Invitation',
                text: shareText,
                url: window.location.origin
            })
            .then(() => console.log('Share successful'))
            .catch((error) => console.log('Error sharing:', error));
        } else {
            copyReferralCode();
        }
    }
</script>
</body>
</html>