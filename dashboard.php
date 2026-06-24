<?php
// dashboard.php - User Dashboard
require_once 'includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access control: regular user only (admins go to admin/dashboard.php)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['reg_success'] = 'Please log in to access your dashboard.';
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];
$success = '';

if (isset($_SESSION['booking_success'])) {
    $success = $_SESSION['booking_success'];
    unset($_SESSION['booking_success']);
}

// Fetch booking history of the user
try {
    $stmt = $pdo->prepare("SELECT b.*, p.title AS package_title, d.name AS destination_name, d.location 
                           FROM bookings b 
                           JOIN packages p ON b.package_id = p.id 
                           JOIN destinations d ON p.destination_id = d.id 
                           WHERE b.user_id = :user_id 
                           ORDER BY b.id DESC");
    $stmt->execute(['user_id' => $user_id]);
    $bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    $bookings = [];
    $error_msg = "Database error fetching bookings: " . $e->getMessage();
}
?>

<div class="container">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_msg)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <div class="dashboard-grid">
        <!-- Sidebar Menu -->
        <aside class="dashboard-sidebar">
            <div class="profile-card">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <h3 class="profile-name"><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <span class="profile-role">Regular Traveler</span>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboard.php" class="sidebar-link active">
                        📅 My Bookings
                    </a>
                </li>
                <li>
                    <a href="profile.php" class="sidebar-link">
                        👤 Edit Profile
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="sidebar-link" style="color: var(--danger-color);">
                        🚪 Sign Out
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Dashboard View -->
        <section class="dashboard-main">
            <h2 class="dashboard-section-title">My Travel Bookings</h2>
            
            <?php if (!empty($bookings)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Package / Destination</th>
                                <th>Travel Date</th>
                                <th>Passengers</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $bk): ?>
                                <tr>
                                    <td><strong>#TG-<?php echo str_pad($bk['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--primary-color);"><?php echo htmlspecialchars($bk['package_title']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);">📍 <?php echo htmlspecialchars($bk['destination_name']) . ', ' . htmlspecialchars($bk['location']); ?></div>
                                    </td>
                                    <td><?php echo date('d M, Y', strtotime($bk['booking_date'])); ?></td>
                                    <td class="text-center"><?php echo $bk['passengers']; ?></td>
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
            <?php else: ?>
                <div style="text-align: center; padding: 40px 20px;">
                    <span style="font-size: 3rem;">🧳</span>
                    <h3 style="margin-top: 15px; font-weight: 700; color: var(--text-secondary);">No Bookings Found</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 24px; font-size: 0.95rem;">You haven't reserved any vacation packages yet. Let's find your first journey!</p>
                    <a href="packages.php" class="btn btn-primary">Browse Packages</a>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
