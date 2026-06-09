<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #6a11cb, #2575fc);">
    <div class="container-fluid">
        <!-- Brand Logo -->
        <a class="navbar-brand" href="#" style="font-weight: bold; font-size: 1.5rem;">
        King Investment - Agent Dashboard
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
                    <a class="nav-link active" aria-current="page" href="agent_dashboard.php" style="font-size: 1.1rem;">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>

                <!-- Settings Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 1.1rem;">
                        <i class="fas fa-cog me-1"></i>Settings
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="settingsDropdown" style="border: none; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
                        <li>
                            <a class="dropdown-item" href="update_name.php" style="font-size: 1rem;">
                                <i class="fas fa-user-edit me-2"></i>Update Name
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="update_password.php" style="font-size: 1rem;">
                                <i class="fas fa-key me-2"></i>Update Password
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Logout Link -->
                <li class="nav-item">
                    <a class="nav-link" href="../../auth/logout.php" style="font-size: 1.1rem;">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>