<?php
// admin/bookings.php - Manage User Bookings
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

$error = '';
$success = '';

// Handle Status Confirm action
if (isset($_GET['confirm'])) {
    $booking_id = intval($_GET['confirm']);
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = :id");
        $stmt->execute(['id' => $booking_id]);
        $_SESSION['booking_action_success'] = "Booking #TG-{$booking_id} has been confirmed successfully.";
        header("Location: bookings.php");
        exit;
    } catch (PDOException $e) {
        $error = 'Failed to update booking status: ' . $e->getMessage();
    }
}

// Handle Status Cancel action
if (isset($_GET['cancel'])) {
    $booking_id = intval($_GET['cancel']);
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = :id");
        $stmt->execute(['id' => $booking_id]);
        $_SESSION['booking_action_success'] = "Booking #TG-{$booking_id} has been cancelled.";
        header("Location: bookings.php");
        exit;
    } catch (PDOException $e) {
        $error = 'Failed to cancel booking: ' . $e->getMessage();
    }
}

// Check session alerts
if (isset($_SESSION['booking_action_success'])) {
    $success = $_SESSION['booking_action_success'];
    unset($_SESSION['booking_action_success']);
}

// Fetch all bookings
try {
    $stmt = $pdo->query("SELECT b.*, u.username, u.email AS user_email, p.title AS package_title, d.name AS destination_name, d.location 
                         FROM bookings b 
                         JOIN users u ON b.user_id = u.id 
                         JOIN packages p ON b.package_id = p.id 
                         JOIN destinations d ON p.destination_id = d.id 
                         ORDER BY b.id DESC");
    $bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    $bookings = [];
    $error = 'Failed to fetch bookings list: ' . $e->getMessage();
}
?>

<div class="container">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="dashboard-grid">
        <!-- Sidebar Navigation -->
        <aside class="dashboard-sidebar">
            <div class="profile-card">
                <div class="profile-avatar" style="background-color: var(--primary-color);">A</div>
                <h3 class="profile-name"><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <span class="profile-role">Administrator</span>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="sidebar-link">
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
                    <a href="<?php echo BASE_URL; ?>admin/bookings.php" class="sidebar-link active">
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

        <!-- Main Bookings List Panel -->
        <section class="dashboard-main">
            <h2 class="dashboard-section-title">All Customer Bookings</h2>
            
            <?php if (!empty($bookings)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer Details</th>
                                <th>Package / Destination</th>
                                <th>Travel Date</th>
                                <th class="text-center">Pax</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $bk): ?>
                                <tr>
                                    <td><strong>#TG-<?php echo str_pad($bk['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($bk['username']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo htmlspecialchars($bk['user_email']); ?></div>
                                    </td>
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
                                    <td class="text-center" style="white-space: nowrap;">
                                        <?php if ($bk['status'] === 'Pending'): ?>
                                            <a href="bookings.php?confirm=<?php echo $bk['id']; ?>" class="btn btn-primary btn-sm" style="background-color: var(--success-color); padding: 4px 10px; margin-right: 5px;">Confirm</a>
                                            <a href="bookings.php?cancel=<?php echo $bk['id']; ?>" class="btn btn-danger btn-sm" style="padding: 4px 10px;" onclick="return confirm('Are you sure you want to cancel booking #TG-<?php echo $bk['id']; ?>?');">Cancel</a>
                                        <?php elseif ($bk['status'] === 'Confirmed'): ?>
                                            <a href="bookings.php?cancel=<?php echo $bk['id']; ?>" class="btn btn-danger btn-sm" style="padding: 4px 10px;" onclick="return confirm('Cancel this confirmed booking?');">Cancel</a>
                                        <?php else: ?>
                                            <a href="bookings.php?confirm=<?php echo $bk['id']; ?>" class="btn btn-primary btn-sm" style="background-color: var(--success-color); padding: 4px 10px;">Re-Confirm</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: var(--text-secondary);">No customer booking histories found in the database.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
