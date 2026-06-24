<?php
// header.php - Global navigation header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Detect current page file name to toggle 'active' class on menu links
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelGo - Plan & Book Your Next Journey</title>
    <!-- Main stylesheet using absolute path from BASE_URL -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="<?php echo BASE_URL; ?>index.php" class="logo">
                Travel<span>Go</span>
            </a>
            
            <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <ul class="nav-menu" id="nav-menu">
                <li>
                    <a href="<?php echo BASE_URL; ?>index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>destinations.php" class="nav-link <?php echo ($current_page == 'destinations.php') ? 'active' : ''; ?>">Destinations</a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>packages.php" class="nav-link <?php echo ($current_page == 'packages.php') ? 'active' : ''; ?>">Packages</a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php' && strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? 'active' : ''; ?>">Admin Panel</a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php' && strpos($_SERVER['PHP_SELF'], '/admin/') === false) ? 'active' : ''; ?>">My Dashboard</a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?php echo BASE_URL; ?>profile.php" class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-danger btn-sm">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="<?php echo BASE_URL; ?>login.php" class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-primary btn-sm">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </header>
    <!-- Page Content Wrapper -->
    <main class="py-40">
