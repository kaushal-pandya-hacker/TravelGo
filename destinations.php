<?php
// destinations.php - Browse Destinations
require_once 'includes/db.php';
require_once 'includes/header.php';

// Retrieve filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$weather = isset($_GET['weather']) ? trim($_GET['weather']) : '';

// Build dynamic query
$query = "SELECT * FROM destinations WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE :search OR location LIKE :search OR description LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

if (!empty($weather)) {
    $query .= " AND weather = :weather";
    $params['weather'] = $weather;
}

$query .= " ORDER BY name ASC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $destinations = $stmt->fetchAll();
} catch (PDOException $e) {
    $destinations = [];
    $error_msg = "Error retrieving destinations: " . $e->getMessage();
}
?>

<div class="container">
    <div class="text-center">
        <h1 class="section-title">Explore Our Destinations</h1>
        <p class="section-subtitle">Discover gorgeous spots across the globe sorted by climate and popularity</p>
    </div>
    
    <!-- Filter Search Form -->
    <div class="finder-widget" style="margin-top: 0; margin-bottom: 40px; padding: 20px;">
        <form action="destinations.php" method="GET" class="finder-form" style="grid-template-columns: 2fr 1fr auto;">
            <div class="form-group">
                <label for="search">Search Keywords</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Search by name, location..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <div class="form-group">
                <label for="weather">Climate Weather</label>
                <select name="weather" id="weather" class="form-control">
                    <option value="">All Climates</option>
                    <option value="Moderate" <?php echo ($weather === 'Moderate') ? 'selected' : ''; ?>>Moderate</option>
                    <option value="Cold" <?php echo ($weather === 'Cold') ? 'selected' : ''; ?>>Cold</option>
                    <option value="Hot" <?php echo ($weather === 'Hot') ? 'selected' : ''; ?>>Hot</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="height: 48px;">Filter</button>
                <?php if (!empty($search) || !empty($weather)): ?>
                    <a href="destinations.php" class="btn btn-secondary" style="height: 48px; display: inline-flex; align-items: center; justify-content: center;">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <?php if (isset($error_msg)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <!-- Destinations Grid -->
    <?php if (!empty($destinations)): ?>
        <div class="grid-3">
            <?php foreach ($destinations as $dest): ?>
                <div class="card">
                    <div class="card-img-wrapper">
                        <span class="card-weather-tag"><?php echo htmlspecialchars($dest['weather']); ?></span>
                        <div style="background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 700;">
                            <?php echo htmlspecialchars($dest['name']); ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($dest['name']); ?></h3>
                        <div class="card-location">📍 <?php echo htmlspecialchars($dest['location']); ?></div>
                        <p class="card-text"><?php echo htmlspecialchars($dest['description']); ?></p>
                        
                        <div class="card-footer">
                            <span style="font-size: 0.9rem; color: var(--text-secondary);">Climate: <strong><?php echo htmlspecialchars($dest['weather']); ?></strong></span>
                            <a href="packages.php?destination_id=<?php echo $dest['id']; ?>" class="btn btn-secondary btn-sm">View Packages</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-40">
            <p style="font-size: 1.2rem; color: var(--text-secondary);">No destinations match your search filters.</p>
            <a href="destinations.php" class="btn btn-primary mt-20">View All Destinations</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
