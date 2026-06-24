<?php
// packages.php - Browse Tour Packages
require_once 'includes/db.php';
require_once 'includes/header.php';

// Filter by destination ID if specified in URL query
$dest_id = isset($_GET['destination_id']) ? intval($_GET['destination_id']) : 0;

$query = "SELECT p.*, d.name AS destination_name, d.location 
          FROM packages p 
          JOIN destinations d ON p.destination_id = d.id";
$params = [];

if ($dest_id > 0) {
    $query .= " WHERE p.destination_id = :dest_id";
    $params['dest_id'] = $dest_id;
}

$query .= " ORDER BY p.price ASC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $packages = $stmt->fetchAll();
    
    // Get destination name for subtitle if filtered
    $filter_title = "All Available Packages";
    if ($dest_id > 0 && !empty($packages)) {
        $filter_title = "Packages for " . $packages[0]['destination_name'];
    }
} catch (PDOException $e) {
    $packages = [];
    $error_msg = "Error retrieving packages: " . $e->getMessage();
}
?>

<div class="container">
    <div class="text-center">
        <h1 class="section-title"><?php echo htmlspecialchars($filter_title); ?></h1>
        <p class="section-subtitle">Select a package below to start booking your vacation</p>
    </div>
    
    <?php if (isset($error_msg)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <!-- Packages Grid -->
    <?php if (!empty($packages)): ?>
        <div class="grid-3">
            <?php foreach ($packages as $pkg): ?>
                <div class="card">
                    <div class="card-img-wrapper">
                        <span class="card-weather-tag">⏳ <?php echo htmlspecialchars($pkg['duration_days']); ?> Days</span>
                        <div style="background: linear-gradient(135deg, #2196f3 0%, #0d47a1 100%); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 700;">
                            <?php echo htmlspecialchars($pkg['destination_name']); ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($pkg['title']); ?></h3>
                        <div class="card-location">📍 <?php echo htmlspecialchars($pkg['location']); ?></div>
                        <p class="card-text"><?php echo htmlspecialchars($pkg['description']); ?></p>
                        
                        <div class="card-footer">
                            <div>
                                <div class="card-price">₹<?php echo number_format($pkg['price'], 2); ?></div>
                                <span class="card-duration">per person</span>
                            </div>
                            <a href="booking.php?package_id=<?php echo $pkg['id']; ?>" class="btn btn-primary">Book Package</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-40">
            <p style="font-size: 1.2rem; color: var(--text-secondary);">No travel packages found for this destination.</p>
            <a href="packages.php" class="btn btn-primary mt-20">View All Packages</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
