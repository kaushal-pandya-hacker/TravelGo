<?php
// admin/destinations.php - Manage Destinations (CRUD)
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
        $stmt = $pdo->prepare("DELETE FROM destinations WHERE id = :id");
        $stmt->execute(['id' => $delete_id]);
        $_SESSION['crud_success'] = 'Destination deleted successfully!';
        header("Location: destinations.php");
        exit;
    } catch (PDOException $e) {
        $error = 'Failed to delete destination. It might be linked to active packages: ' . $e->getMessage();
    }
}

// Session messages
if (isset($_SESSION['crud_success'])) {
    $success = $_SESSION['crud_success'];
    unset($_SESSION['crud_success']);
}

// 2. EDIT / ADD FORM HANDLING
$edit_mode = false;
$edit_dest = null;

if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_mode = true;
    try {
        $stmt = $pdo->prepare("SELECT * FROM destinations WHERE id = :id");
        $stmt->execute(['id' => $edit_id]);
        $edit_dest = $stmt->fetch();
        if (!$edit_dest) {
            $error = 'Destination not found.';
            $edit_mode = false;
        }
    } catch (PDOException $e) {
        $error = 'Error fetching destination details: ' . $e->getMessage();
    }
}

// Handle Add/Edit postback
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $weather = trim($_POST['weather']);
    
    if (empty($name) || empty($location) || empty($description) || empty($image) || empty($weather)) {
        $error = 'All fields are required.';
    } else {
        try {
            if (isset($_POST['action_add'])) {
                // ADD NEW DESTINATION
                $stmt = $pdo->prepare("INSERT INTO destinations (name, location, description, image, weather) VALUES (:name, :location, :description, :image, :weather)");
                $stmt->execute([
                    'name'        => $name,
                    'location'    => $location,
                    'description' => $description,
                    'image'       => $image,
                    'weather'     => $weather
                ]);
                $_SESSION['crud_success'] = 'Destination added successfully!';
                header("Location: destinations.php");
                exit;
            } elseif (isset($_POST['action_edit']) && $edit_mode) {
                // EDIT EXISTING DESTINATION
                $stmt = $pdo->prepare("UPDATE destinations SET name = :name, location = :location, description = :description, image = :image, weather = :weather WHERE id = :id");
                $stmt->execute([
                    'name'        => $name,
                    'location'    => $location,
                    'description' => $description,
                    'image'       => $image,
                    'weather'     => $weather,
                    'id'          => $edit_dest['id']
                ]);
                $_SESSION['crud_success'] = 'Destination updated successfully!';
                header("Location: destinations.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Fetch all destinations for display
try {
    $stmt = $pdo->query("SELECT * FROM destinations ORDER BY id DESC");
    $destinations = $stmt->fetchAll();
} catch (PDOException $e) {
    $destinations = [];
    $error = 'Failed to load destinations: ' . $e->getMessage();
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
                    <a href="<?php echo BASE_URL; ?>admin/destinations.php" class="sidebar-link active">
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

        <!-- Main CRUD Area -->
        <section class="dashboard-main">
            <!-- Add / Edit Destination Form -->
            <div class="card" style="padding: 30px; margin-bottom: 40px; border-left: 5px solid var(--primary-light);">
                <h3 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-color);">
                    <?php echo $edit_mode ? '✏️ Edit Destination Details' : '➕ Add New Destination'; ?>
                </h3>
                
                <form action="destinations.php<?php echo $edit_mode ? '?edit=' . $edit_dest['id'] : ''; ?>" method="POST" class="auth-form" style="margin: 0; width: 100%;">
                    <div class="modal-form">
                        <div class="form-group">
                            <label for="name">Destination Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Himalayan Retreat" value="<?php echo $edit_mode ? htmlspecialchars($edit_dest['name']) : (isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Location (Country / State)</label>
                            <input type="text" name="location" id="location" class="form-control" placeholder="e.g. India" value="<?php echo $edit_mode ? htmlspecialchars($edit_dest['location']) : (isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Image Filename (or Full URL)</label>
                            <input type="text" name="image" id="image" class="form-control" placeholder="e.g. himalayan.jpg" value="<?php echo $edit_mode ? htmlspecialchars($edit_dest['image']) : (isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="weather">Climate Type</label>
                            <select name="weather" id="weather" class="form-control" required>
                                <option value="Moderate" <?php echo ($edit_mode && $edit_dest['weather'] === 'Moderate') ? 'selected' : ''; ?>>Moderate</option>
                                <option value="Cold" <?php echo ($edit_mode && $edit_dest['weather'] === 'Cold') ? 'selected' : ''; ?>>Cold</option>
                                <option value="Hot" <?php echo ($edit_mode && $edit_dest['weather'] === 'Hot') ? 'selected' : ''; ?>>Hot</option>
                            </select>
                        </div>
                        
                        <div class="form-group form-group-full">
                            <label for="description">Short Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Describe the scenery, activities, attractions..." style="resize: vertical; font-family: inherit;" required><?php echo $edit_mode ? htmlspecialchars($edit_dest['description']) : (isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px; display: flex; gap: 10px;">
                        <?php if ($edit_mode): ?>
                            <button type="submit" name="action_edit" class="btn btn-primary">Save Changes</button>
                            <a href="destinations.php" class="btn btn-secondary" style="display: inline-flex; align-items: center; justify-content: center;">Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="action_add" class="btn btn-primary">Add Destination</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Destinations List Table -->
            <h3 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-color);">All Destinations</h3>
            
            <?php if (!empty($destinations)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name / Location</th>
                                <th>Climate</th>
                                <th>Description</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($destinations as $dest): ?>
                                <tr>
                                    <td>#<?php echo $dest['id']; ?></td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($dest['name']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);">📍 <?php echo htmlspecialchars($dest['location']); ?></div>
                                    </td>
                                    <td>
                                        <?php 
                                            $tag_color = 'var(--secondary-color)';
                                            if ($dest['weather'] === 'Cold') $tag_color = 'var(--primary-light)';
                                            if ($dest['weather'] === 'Hot') $tag_color = 'var(--warning-color)';
                                        ?>
                                        <span class="badge" style="background-color: <?php echo $tag_color; ?>;">
                                            <?php echo htmlspecialchars($dest['weather']); ?>
                                        </span>
                                    </td>
                                    <td style="max-width: 250px; font-size: 0.85rem; color: var(--text-secondary);">
                                        <?php echo htmlspecialchars(substr($dest['description'], 0, 90)) . '...'; ?>
                                    </td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="destinations.php?edit=<?php echo $dest['id']; ?>" class="btn btn-secondary btn-sm" style="padding: 4px 10px; margin-right: 5px;">Edit</a>
                                        <a href="destinations.php?delete=<?php echo $dest['id']; ?>" class="btn btn-danger btn-sm" style="padding: 4px 10px;" onclick="return confirm('Are you sure you want to delete this destination? All linked packages and bookings will be lost!');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: var(--text-secondary);">No destinations registered. Add one using the form above.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
