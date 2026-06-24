<?php
// admin/dashboard.php - Admin Dashboard Overview
require_once '../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access Control: Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['reg_success'] = 'Access denied. Administrator privileges required.';
    header("Location: ../login.php");
    exit;
}

require_once '../includes/header.php';

// Fetch overall counts
try {
    $dest_count = $pdo->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
    $pkg_count = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
    $user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $booking_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    
    // Fetch latest 5 bookings
    $stmt = $pdo->query("SELECT b.*, u.username, p.title AS package_title 
                         FROM bookings b 
                         JOIN users u ON b.user_id = u.id 
                         JOIN packages p ON b.package_id = p.id 
                         ORDER BY b.id DESC LIMIT 5");
    $recent_bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<div class="container">
    <div class="dashboard-grid">
        <!-- Admin Sidebar Menu -->
        <aside class="dashboard-sidebar">
            <div class="profile-card">
                <div class="profile-avatar" style="background-color: var(--primary-color);">
                    A
                </div>
                <h3 class="profile-name"><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <span class="profile-role" style="color: var(--primary-light);">Administrator</span>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="sidebar-link active">
                        📊 Overview Stats
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/destinations.php" class="sidebar-link">
                        🗺️ Manage Destinations
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/packages.php" class="sidebar-link">
                        📦 Manage Packages
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/bookings.php" class="sidebar-link">
                        📑 Manage Bookings
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/users.php" class="sidebar-link">
                        👥 Manage Users
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>profile.php" class="sidebar-link">
                        👤 Edit Profile
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>logout.php" class="sidebar-link" style="color: var(--danger-color);">
                        🚪 Sign Out
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Admin Panel Content -->
        <section class="dashboard-main">
            <h2 class="dashboard-section-title">Admin Dashboard Overview</h2>
            
            <!-- Statistics Grid Card Deck -->
            <div class="stats-grid">
                <div class="stat-card" style="border-left-color: var(--primary-light);">
                    <div class="stat-num"><?php echo $dest_count; ?></div>
                    <div class="stat-label">Destinations</div>
                </div>
                <div class="stat-card" style="border-left-color: var(--secondary-color);">
                    <div class="stat-num"><?php echo $pkg_count; ?></div>
                    <div class="stat-label">Travel Packages</div>
                </div>
                <div class="stat-card" style="border-left-color: var(--success-color);">
                    <div class="stat-num"><?php echo $booking_count; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-card" style="border-left-color: var(--warning-color);">
                    <div class="stat-num"><?php echo $user_count; ?></div>
                    <div class="stat-label">Registered Users</div>
                </div>
            </div>
            
            <!-- Recent Bookings Table Section -->
            <h3 style="font-weight: 700; margin-top: 40px; margin-bottom: 15px; color: var(--primary-color);">Recent Activity: Latest Bookings</h3>
            
            <?php if (!empty($recent_bookings)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Package</th>
                                <th>Travel Date</th>
                                <th>Total Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_bookings as $bk): ?>
                                <tr>
                                    <td>#TG-<?php echo str_pad($bk['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><strong><?php echo htmlspecialchars($bk['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($bk['package_title']); ?></td>
                                    <td><?php echo date('d M, Y', strtotime($bk['booking_date'])); ?></td>
                                    <td style="font-weight: 600; color: var(--primary-light);">₹<?php echo number_format($bk['total_price'], 2); ?></td>
                                    <td>
                                        <?php 
                                            $status_class = 'status-pending';
                                            if ($bk['status'] === 'Confirmed') $status_class = 'status-confirmed';
                                            if ($bk['status'] === 'Cancelled') $status_class = 'status-cancelled';
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo htmlspecialchars($bk['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 20px; text-align: right;">
                    <a href="<?php echo BASE_URL; ?>admin/bookings.php" class="btn btn-secondary btn-sm">View All Bookings &rarr;</a>
                </div>
            <?php else: ?>
                <p style="color: var(--text-secondary);">No bookings recorded in the system yet.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
