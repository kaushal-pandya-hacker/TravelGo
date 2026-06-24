<?php
// profile.php - Edit User Profile
require_once 'includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication
if (!isset($_SESSION['user_id'])) {
    $_SESSION['reg_success'] = 'Please log in to edit your profile.';
    header("Location: login.php");
    exit;
}

require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch current user details from database
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $user_id]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($email)) {
        $error = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Check if email is already taken by another user
            $email_check = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
            $email_check->execute(['email' => $email, 'id' => $user_id]);
            
            if ($email_check->rowCount() > 0) {
                $error = 'Email address is already in use by another user.';
            } else {
                // If updating password
                if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
                    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                        $error = 'To change password, please fill in current, new, and confirm password fields.';
                    } elseif (!password_verify($current_password, $user['password'])) {
                        $error = 'Current password is incorrect.';
                    } elseif (strlen($new_password) < 6) {
                        $error = 'New password must be at least 6 characters.';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'New password confirmation does not match.';
                    } else {
                        // All password validations passed. Hash and update email & password
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $update_stmt = $pdo->prepare("UPDATE users SET email = :email, password = :password WHERE id = :id");
                        $update_stmt->execute([
                            'email'    => $email,
                            'password' => $hashed_password,
                            'id'       => $user_id
                        ]);
                        
                        $success = 'Profile and password updated successfully!';
                        // Update session email
                        $_SESSION['email'] = $email;
                        
                        // Refresh user data
                        $user['password'] = $hashed_password;
                    }
                } else {
                    // Update email only
                    $update_stmt = $pdo->prepare("UPDATE users SET email = :email WHERE id = :id");
                    $update_stmt->execute([
                        'email' => $email,
                        'id'    => $user_id
                    ]);
                    $success = 'Profile email updated successfully!';
                    $_SESSION['email'] = $email;
                }
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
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
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <h3 class="profile-name"><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <span class="profile-role"><?php echo ($_SESSION['role'] === 'admin') ? 'Administrator' : 'Regular Traveler'; ?></span>
            </div>
            
            <ul class="sidebar-menu">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li>
                        <a href="admin/dashboard.php" class="sidebar-link">
                            📊 Overview Stats
                        </a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="dashboard.php" class="sidebar-link">
                            📅 My Bookings
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="profile.php" class="sidebar-link active">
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

        <!-- Profile Update Details Form -->
        <section class="dashboard-main">
            <h2 class="dashboard-section-title">Edit Account Details</h2>
            
            <form action="profile.php" method="POST" class="auth-form" style="margin: 0; width: 100%;">
                <input type="hidden" name="update_profile" value="1">
                
                <div class="form-group">
                    <label>Username (Cannot be changed)</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" disabled style="background-color: #f1f5f9; cursor: not-allowed; font-weight: 600;">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? $_SESSION['email']); ?>" required>
                </div>
                
                <h3 style="font-weight: 700; margin-top: 30px; margin-bottom: 15px; font-size: 1.15rem; color: var(--primary-color); border-top: 1px solid var(--border-color); padding-top: 20px;">Change Password (Optional)</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 20px;">Leave these fields blank if you do not wish to update your login password.</p>
                
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Required for password change">
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Min 6 characters">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: auto; padding: 12px 30px; margin-top: 10px;">Update Profile</button>
            </form>
        </section>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
