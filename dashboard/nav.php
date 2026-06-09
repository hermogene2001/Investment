<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <!-- <div class="containe"> -->
        <!-- Brand Logo -->
        <a class="navbar-brand" href="client_dashboard.php">
            <img src="../logo.png" alt="King Investment Logo" width="40" height="40" class="d-inline-block align-text-top">
            <span class="brand-text">King Investment</span>
        </a>

        <!-- Toggle Button for Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Home Link -->
                <li class="nav-item">
                    <a class="nav-link" href="client_dashboard.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>

                <!-- Dashboard Link -->
                <li class="nav-item">
                    <a class="nav-link" href="invite.php">
                        <i class="fas fa-user-friends"></i> Invite Friends
                    </a>
                </li>

                <!-- Investments Link -->
                <li class="nav-item">
                    <a class="nav-link active" href="view_investments.php">
                        <i class="fas fa-coins"></i> Investments
                    </a>
                </li>

                <!-- Notifications Dropdown -->
                <!-- <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i> Notifications
                        <span class="badge notification-badge">3</span> 
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="notification-item">
                                    <div class="notification-icon bg-primary">
                                        <i class="fas fa-gift"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p class="notification-title">New Investment Plan Added</p>
                                        <p class="notification-time"><i class="far fa-clock"></i> 2 hours ago</p>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="notification-item">
                                    <div class="notification-icon bg-success">
                                        <i class="fas fa-user-edit"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p class="notification-title">Your Account Has Been Updated</p>
                                        <p class="notification-time"><i class="far fa-clock"></i> Yesterday</p>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="notification-item">
                                    <div class="notification-icon bg-warning">
                                        <i class="fas fa-dollar-sign"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p class="notification-title">Referral Bonus Credited</p>
                                        <p class="notification-time"><i class="far fa-clock"></i> 3 days ago</p>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-center view-all" href="notifications.php">
                                View All Notifications <i class="fas fa-arrow-right"></i>
                            </a>
                        </li>
                    </ul>
                </li> -->

                <!-- User Profile Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?php echo isset($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : '../assets/default-profile.png'; ?>" alt="Profile Picture" width="32" height="32" class="rounded-circle profile-img">
                        <span class="profile-name"><?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Account'; ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li class="dropdown-header text-center">
                            <img src="<?php echo isset($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : '../assets/default-profile.png'; ?>" alt="Profile Picture" width="60" height="60" class="rounded-circle mb-2">
                            <p class="mb-0"><strong><?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?></strong></p>
                            <p class="text-muted small"><?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'user@example.com'; ?></p>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user icon-left"></i> My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="setting.php">
                                <i class="fas fa-cog icon-left"></i> Account Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="my_team.php">
                                <i class="fas fa-user-plus icon-left"></i> My Referrals
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="../auth/logout.php">
                                <i class="fas fa-sign-out-alt icon-left"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Navbar Styling */
    .navbar {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 0.8rem 1rem;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        font-weight: 700;
    }

    .brand-text {
        margin-left: 8px;
        font-size: 1.2rem;
        background: linear-gradient(to right, #ffffff, #FFC312);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .navbar-brand img {
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    }

    .navbar-nav .nav-item {
        margin: 0 3px;
    }

    .navbar-nav .nav-link {
        color: #fff;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        transition: all 0.3s ease;
        position: relative;
    }

    .navbar-nav .nav-link i {
        margin-right: 5px;
    }

    .navbar-nav .nav-link:hover {
        color: #FFC312;
        background-color: rgba(255, 255, 255, 0.1);
    }

    .navbar-nav .nav-link.active {
        color: #FFC312;
        background-color: rgba(255, 255, 255, 0.15);
    }

    .navbar-nav .nav-link.active:after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 20px;
        height: 3px;
        background-color: #FFC312;
        border-radius: 3px;
    }

    /* Profile Image Styling */
    .profile-img {
        border: 2px solid #FFC312;
        box-shadow: 0 0 10px rgba(255, 195, 18, 0.5);
        margin-right: 8px;
        transition: all 0.3s ease;
    }

    .nav-link:hover .profile-img {
        transform: scale(1.1);
    }

    /* Notification Badge */
    .notification-badge {
        position: absolute;
        top: 0;
        right: 0;
        font-size: 0.7rem;
        padding: 0.25rem 0.4rem;
        background-color: #e74c3c;
        border-radius: 50%;
        transform: translate(25%, -25%);
    }

    /* Dropdown Menu Styling */
    .dropdown-menu {
        background: #fff;
        border: none;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        padding: 10px 0;
        margin-top: 15px;
        width: 280px;
        animation: fadeInDown 0.3s ease;
        border-top: 3px solid #FFC312;
    }

    .dropdown-menu:before {
        content: '';
        position: absolute;
        top: -10px;
        right: 20px;
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-bottom: 10px solid #FFC312;
    }

    .dropdown-item {
        color: #555;
        font-size: 14px;
        padding: 8px 20px;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }

    .dropdown-item:hover {
        background: #f8f9fa;
        color: #1e3c72;
        border-left: 3px solid #FFC312;
    }

    .dropdown-item:active {
        background: #e9ecef;
        color: #1e3c72;
    }

    .dropdown-divider {
        margin: 5px 0;
        border-color: #f0f0f0;
    }

    /* Dropdown Toggles */
    .nav-link.dropdown-toggle {
        display: flex;
        align-items: center;
    }

    .dropdown-toggle::after {
        margin-left: 5px;
        vertical-align: middle;
        transition: transform 0.3s ease;
    }

    .dropdown-toggle[aria-expanded="true"]::after {
        transform: rotate(180deg);
    }

    /* Notification Items */
    .notification-item {
        display: flex;
        align-items: center;
        padding: 5px;
    }

    .notification-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: white;
    }

    .notification-content {
        flex: 1;
    }

    .notification-title {
        margin: 0;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    .notification-time {
        margin: 0;
        font-size: 12px;
        color: #999;
    }

    .icon-left {
        width: 20px;
        margin-right: 10px;
        text-align: center;
    }

    /* Dropdown Header */
    .dropdown-header {
        background-color: #f8f9fa;
        border-radius: 8px;
        margin: 0 10px;
        padding: 15px;
    }

    /* View All Link */
    .view-all {
        color: #1e3c72;
        font-weight: 600;
        padding: 10px;
    }

    .view-all:hover {
        background-color: #f0f7ff;
    }

    /* Animation */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mobile adjustments */
    @media (max-width: 991px) {
        .navbar-nav .nav-link.active:after {
            display: none;
        }
        
        .dropdown-menu {
            width: 100%;
            margin-top: 0;
            animation: none;
        }
        
        .dropdown-menu:before {
            display: none;
        }
        
        .profile-name {
            display: inline-block;
        }
    }

    /* Make space for fixed navbar */
    body {
        padding-top: 76px;
    }
</style>