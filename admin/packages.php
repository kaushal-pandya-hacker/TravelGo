<?php
// admin/packages.php - Manage Packages (CRUD)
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

// 1. DELETE ACTION
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM packages WHERE id = :id");
        $stmt->execute(['id' => $delete_id]);
        $_SESSION['crud_success'] = 'Package deleted successfully!';
        header("Location: packages.php");
        exit;
    } catch (PDOException $e) {
        $error = 'Failed to delete package: ' . $e->getMessage();
    }
}

// Session messages
if (isset($_SESSION['crud_success'])) {
    $success = $_SESSION['crud_success'];
    unset($_SESSION['crud_success']);
}

// 2. EDIT / ADD FORM PREPARATION
$edit_mode = false;
$edit_pkg = null;

if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_mode = true;
    try {
        $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = :id");
        $stmt->execute(['id' => $edit_id]);
        $edit_pkg = $stmt->fetch();
        if (!$edit_pkg) {
            $error = 'Package not found.';
            $edit_mode = false;
        }
    } catch (PDOException $e) {
        $error = 'Error fetching package: ' . $e->getMessage();
    }
}

// Fetch all destinations for select dropdown list
try {
    $dest_stmt = $pdo->query("SELECT id, name, location FROM destinations ORDER BY name ASC");
    $destinations = $dest_stmt->fetchAll();
} catch (PDOException $e) {
    $destinations = [];
    $error = 'Failed to load destinations list: ' . $e->getMessage();
}

// Handle Add/Edit postback
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destination_id = intval($_POST['destination_id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $duration_days = intval($_POST['duration_days']);
    $image = trim($_POST['image']);
    
    if ($destination_id <= 0 || empty($title) || empty($description) || $price <= 0 || $duration_days <= 0 || empty($image)) {
        $error = 'All fields are required. Price and duration must be positive values.';
    } else {
        try {
            if (isset($_POST['action_add'])) {
                // ADD NEW PACKAGE
                $stmt = $pdo->prepare("INSERT INTO packages (destination_id, title, description, price, duration_days, image) VALUES (:destination_id, :title, :description, :price, :duration_days, :image)");
                $stmt->execute([
                    'destination_id' => $destination_id,
                    'title'          => $title,
                    'description'    => $description,
                    'price'          => $price,
                    'duration_days'  => $duration_days,
                    'image'          => $image
                ]);
                $_SESSION['crud_success'] = 'Travel package added successfully!';
                header("Location: packages.php");
                exit;
            } elseif (isset($_POST['action_edit']) && $edit_mode) {
                // EDIT EXISTING PACKAGE
                $stmt = $pdo->prepare("UPDATE packages SET destination_id = :destination_id, title = :title, description = :description, price = :price, duration_days = :duration_days, image = :image WHERE id = :id");
                $stmt->execute([
                    'destination_id' => $destination_id,
                    'title'          => $title,
                    'description'    => $description,
                    'price'          => $price,
                    'duration_days'  => $duration_days,
                    'image'          => $image,
                    'id'             => $edit_pkg['id']
                ]);
                $_SESSION['crud_success'] = 'Travel package updated successfully!';
                header("Location: packages.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Fetch all packages for display list
try {
    $stmt = $pdo->query("SELECT p.*, d.name AS destination_name 
                         FROM packages p 
                         JOIN destinations d ON p.destination_id = d.id 
                         ORDER BY p.id DESC");
    $packages = $stmt->fetchAll();
} catch (PDOException $e) {
    $packages = [];
    $error = 'Failed to load packages: ' . $e->getMessage();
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
                    <a href="<?php echo BASE_URL; ?>admin/packages.php" class="sidebar-link active">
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

        <!-- Main CRUD Area -->
        <section class="dashboard-main">
            <!-- Add / Edit Form -->
            <div class="card" style="padding: 30px; margin-bottom: 40px; border-left: 5px solid var(--secondary-color);">
                <h3 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-color);">
                    <?php echo $edit_mode ? '✏️ Edit Package Details' : '➕ Add New Travel Package'; ?>
                </h3>
                
                <form action="packages.php<?php echo $edit_mode ? '?edit=' . $edit_pkg['id'] : ''; ?>" method="POST" class="auth-form" style="margin: 0; width: 100%;">
                    <div class="modal-form">
                        <div class="form-group">
                            <label for="destination_id">Destination Link</label>
                            <select name="destination_id" id="destination_id" class="form-control" required>
                                <option value="">-- Select Destination --</option>
                                <?php foreach ($destinations as $dest): ?>
                                    <option value="<?php echo $dest['id']; ?>" <?php echo (($edit_mode && $edit_pkg['destination_id'] == $dest['id']) || (isset($_POST['destination_id']) && $_POST['destination_id'] == $dest['id'])) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dest['name']) . ' (' . htmlspecialchars($dest['location']) . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="title">Package Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Himalayan Mountain Adventure" value="<?php echo $edit_mode ? htmlspecialchars($edit_pkg['title']) : (isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price Per Person (₹)</label>
                            <input type="number" step="0.01" name="price" id="price" class="form-control" placeholder="e.g. 1499.00" value="<?php echo $edit_mode ? htmlspecialchars($edit_pkg['price']) : (isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''); ?>" required min="0.01">
                        </div>
                        
                        <div class="form-group">
                            <label for="duration_days">Duration (Days)</label>
                            <input type="number" name="duration_days" id="duration_days" class="form-control" placeholder="e.g. 7" value="<?php echo $edit_mode ? htmlspecialchars($edit_pkg['duration_days']) : (isset($_POST['duration_days']) ? htmlspecialchars($_POST['duration_days']) : ''); ?>" required min="1">
                        </div>
                        
                        <div class="form-group form-group-full">
                            <label for="image">Package Card Image Name</label>
                            <input type="text" name="image" id="image" class="form-control" placeholder="e.g. himalayan_pkg.jpg" value="<?php echo $edit_mode ? htmlspecialchars($edit_pkg['image']) : (isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''); ?>" required>
                        </div>
                        
                        <div class="form-group form-group-full">
                            <label for="description">Package Detail Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Detailed itinerary, inclusion of tours and foods, hotel levels..." style="resize: vertical; font-family: inherit;" required><?php echo $edit_mode ? htmlspecialchars($edit_pkg['description']) : (isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px; display: flex; gap: 10px;">
                        <?php if ($edit_mode): ?>
                            <button type="submit" name="action_edit" class="btn btn-primary">Save Changes</button>
                            <a href="packages.php" class="btn btn-secondary" style="display: inline-flex; align-items: center; justify-content: center;">Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="action_add" class="btn btn-primary">Add Package</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Packages List Table -->
            <h3 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-color);">All Tour Packages</h3>
            
            <?php if (!empty($packages)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Package Title</th>
                                <th>Destination</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($packages as $pkg): ?>
                                <tr>
                                    <td>#<?php echo $pkg['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($pkg['title']); ?></strong></td>
                                    <td>📍 <?php echo htmlspecialchars($pkg['destination_name']); ?></td>
                                    <td>⏳ <?php echo $pkg['duration_days']; ?> Days</td>
                                    <td style="font-weight: 600; color: var(--primary-light);">₹<?php echo number_format($pkg['price'], 2); ?></td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="packages.php?edit=<?php echo $pkg['id']; ?>" class="btn btn-secondary btn-sm" style="padding: 4px 10px; margin-right: 5px;">Edit</a>
                                        <a href="packages.php?delete=<?php echo $pkg['id']; ?>" class="btn btn-danger btn-sm" style="padding: 4px 10px;" onclick="return confirm('Are you sure you want to delete this travel package? All user bookings for this package will be deleted!');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: var(--text-secondary);">No packages created yet. Add one using the form above.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
