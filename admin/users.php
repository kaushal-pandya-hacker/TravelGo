<?php
// admin/users.php - Manage Registered Users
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
$current_admin_id = $_SESSION['user_id'];

// Handle Toggle Role action
if (isset($_GET['toggle_role'])) {
    $target_user_id = intval($_GET['toggle_role']);
    
    if ($target_user_id === $current_admin_id) {
        $error = 'You cannot demote or modify your own role.';
    } else {
        try {
            // Get current role of targeted user
            $stmt = $pdo->prepare("SELECT role, username FROM users WHERE id = :id");
            $stmt->execute(['id' => $target_user_id]);
            $target_user = $stmt->fetch();
            
            if ($target_user) {
                $new_role = ($target_user['role'] === 'admin') ? 'user' : 'admin';
                
                $update_stmt = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
                $update_stmt->execute(['role' => $new_role, 'id' => $target_user_id]);
                
                $_SESSION['user_action_success'] = "Role of user '{$target_user['username']}' updated to '{$new_role}' successfully.";
                header("Location: users.php");
                exit;
            } else {
                $error = 'User not found.';
            }
        } catch (PDOException $e) {
            $error = 'Failed to toggle user role: ' . $e->getMessage();
        }
    }
}

// Handle Delete User action
if (isset($_GET['delete'])) {
    $target_user_id = intval($_GET['delete']);
    
    if ($target_user_id === $current_admin_id) {
        $error = 'You cannot delete your own administrator account.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT username FROM users WHERE id = :id");
            $stmt->execute(['id' => $target_user_id]);
            $target_user = $stmt->fetch();
            
            if ($target_user) {
                $delete_stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
                $delete_stmt->execute(['id' => $target_user_id]);
                
                $_SESSION['user_action_success'] = "User account '{$target_user['username']}' and all their bookings have been permanently deleted.";
                header("Location: users.php");
                exit;
            } else {
                $error = 'User not found.';
            }
        } catch (PDOException $e) {
            $error = 'Failed to delete user: ' . $e->getMessage();
        }
    }
}

// Check session alerts
if (isset($_SESSION['user_action_success'])) {
    $success = $_SESSION['user_action_success'];
    unset($_SESSION['user_action_success']);
}

// Fetch all registered users
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
    $error = 'Failed to load users list: ' . $e->getMessage();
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
                    <a href="<?php echo BASE_URL; ?>admin/bookings.php" class="sidebar-link">
                        📑 Manage Bookings
                    </a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>admin/users.php" class="sidebar-link active">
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

        <!-- Main Users List Panel -->
        <section class="dashboard-main">
            <h2 class="dashboard-section-title">Manage Registered Users</h2>
            
            <?php if (!empty($users)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Username</th>
                                <th>Email Address</th>
                                <th>System Role</th>
                                <th>Registered Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>#<?php echo $u['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td>
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="badge" style="background-color: var(--primary-color);">Admin</span>
                                        <?php else: ?>
                                            <span class="badge" style="background-color: var(--secondary-color);">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d M, Y', strtotime($u['created_at'])); ?></td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <?php if ($u['id'] !== $current_admin_id): ?>
                                            <a href="users.php?toggle_role=<?php echo $u['id']; ?>" class="btn btn-secondary btn-sm" style="padding: 4px 10px; margin-right: 5px;">
                                                Toggle Role
                                            </a>
                                            <a href="users.php?delete=<?php echo $u['id']; ?>" class="btn btn-danger btn-sm" style="padding: 4px 10px;" onclick="return confirm('Are you sure you want to permanently delete user \'<?php echo $u['username']; ?>\'? All their booking histories will be deleted.');">
                                                Delete
                                            </a>
                                        <?php else: ?>
                                            <span style="font-size: 0.85rem; color: var(--text-secondary); font-style: italic;">Active Session</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: var(--text-secondary);">No user records found in the database.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
