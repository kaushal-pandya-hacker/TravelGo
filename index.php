<?php
// index.php - Home Page
require_once 'includes/db.php';
require_once 'includes/header.php';

// Initialize recommendation variables
$rec_result = null;
$finder_submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['find_destination'])) {
    $finder_submitted = true;
    $budget = floatval($_POST['budget']);
    $duration = intval($_POST['duration']);
    $weather = trim($_POST['weather']);
    
    // Sanitize values and compile arguments
    // Use escapeshellarg to prevent command injection
    $script_path = __DIR__ . '/python/recommend.py';
    $esc_script = escapeshellarg($script_path);
    $esc_weather = escapeshellarg($weather);
    
    // Run the Python script and catch output
    $command = "python $esc_script $budget $duration $esc_weather 2>&1";
    $output = shell_exec($command);
    
    if ($output) {
        $rec_result = json_decode($output, true);
    } else {
        $rec_result = [
            'status' => 'error',
            'message' => 'Failed to run the recommendation engine. Please ensure Python 3 is installed and added to the environment variables.'
        ];
    }
}

// Fetch featured packages from the database
try {
    $stmt = $pdo->query("SELECT p.*, d.name AS destination_name, d.location 
                         FROM packages p 
                         JOIN destinations d ON p.destination_id = d.id 
                         ORDER BY p.id DESC LIMIT 3");
    $featured_packages = $stmt->fetchAll();
} catch (PDOException $e) {
    $featured_packages = [];
}
?>

<!-- Hero Banner Section -->
<section class="hero" style="margin-top: -40px;">
    <div class="container hero-grid">
        <div class="hero-left">
            <h1>Discover India's Royal Splendor</h1>
            <p>Immerse yourself in grand heritage, serene escapes, and tailor-made luxury tours.</p>
            
            <form action="<?php echo BASE_URL; ?>destinations.php" method="GET" class="search-box">
                <input type="text" name="search" placeholder="Search royal destinations..." class="search-input" required>
                <button type="submit" class="btn btn-primary">Explore</button>
            </form>
        </div>
        
        <div class="hero-right perspective-container">
            <div class="tilt-card-wrapper">
                <div class="badge-3d">✨ Luxury Tour</div>
                <a href="<?php echo BASE_URL; ?>booking.php?package_id=1" class="tilt-card" id="hero-tilt-card" style="display: flex; text-decoration: none; color: inherit;">
                    <div class="tilt-card-img" style="background: linear-gradient(135deg, rgba(11,17,30,0.4) 0%, rgba(11,17,30,0.95) 100%); display: flex; align-items: center; justify-content: center; color: rgba(197,160,89,0.15); font-size: 8rem; font-weight: 800; user-select: none;">🏔️</div>
                    <div class="tilt-card-info">
                        <h3>Himalayan Mountain Adventure</h3>
                        <p>Experience the snow-capped peak resort retreats</p>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; transform: translateZ(30px);">
                            <div class="tilt-card-price" style="margin: 0;">From ₹45,000</div>
                            <span class="btn btn-primary btn-sm" style="font-weight: 700; font-size: 0.8rem; padding: 6px 14px; border-radius: 30px;">Book Now</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Recommendation Finder Widget -->
    <section class="finder-widget">
        <h2 class="widget-title">✨ Curate Your Royal Journey (AI Concierge)</h2>
        <form action="index.php" method="POST" class="finder-form">
            <input type="hidden" name="find_destination" value="1">
            
            <div class="form-group">
                <label for="budget">Your Max Budget (₹)</label>
                <input type="number" name="budget" id="budget" class="form-control" placeholder="e.g. 1500" value="<?php echo isset($_POST['budget']) ? htmlspecialchars($_POST['budget']) : '1500'; ?>" required min="1">
            </div>
            
            <div class="form-group">
                <label for="duration">Trip Duration (Days)</label>
                <input type="number" name="duration" id="duration" class="form-control" placeholder="e.g. 6" value="<?php echo isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : '6'; ?>" required min="1">
            </div>
            
            <div class="form-group">
                <label for="weather">Preferred Weather</label>
                <select name="weather" id="weather" class="form-control" required>
                    <option value="Moderate" <?php echo (isset($_POST['weather']) && $_POST['weather'] == 'Moderate') ? 'selected' : ''; ?>>Moderate</option>
                    <option value="Cold" <?php echo (isset($_POST['weather']) && $_POST['weather'] == 'Cold') ? 'selected' : ''; ?>>Cold</option>
                    <option value="Hot" <?php echo (isset($_POST['weather']) && $_POST['weather'] == 'Hot') ? 'selected' : ''; ?>>Hot</option>
                </select>
            </div>
            
            <div>
                <button type="submit" class="btn btn-primary" style="height: 48px;">Find Destination</button>
            </div>
        </form>
        
        <!-- Display Recommendation Results -->
        <?php if ($finder_submitted): ?>
            <div class="recommendation-result">
                <?php if ($rec_result && $rec_result['status'] === 'success'): ?>
                    <h3>🎉 Recommended Destinations For You</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">Based on your inputs, we recommend the following destinations:</p>
                    
                    <div class="grid-3">
                        <?php foreach ($rec_result['data'] as $rec): ?>
                            <div class="card" style="box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                                <div class="card-img-wrapper" style="height: 150px;">
                                    <div class="card-weather-tag"><?php echo htmlspecialchars($rec['weather']); ?></div>
                                    <div style="background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                        <?php echo htmlspecialchars($rec['name']); ?>
                                    </div>
                                </div>
                                <div class="card-body" style="padding: 15px;">
                                    <h4 class="card-title" style="font-size: 1.1rem;"><?php echo htmlspecialchars($rec['name']); ?></h4>
                                    <div class="card-location">📍 <?php echo htmlspecialchars($rec['location']); ?></div>
                                    <p class="card-text" style="font-size: 0.85rem; margin-bottom: 12px;"><?php echo htmlspecialchars(substr($rec['description'], 0, 80)) . '...'; ?></p>
                                    
                                    <div class="card-footer" style="padding-top: 10px;">
                                        <div class="card-price" style="font-size: 1.15rem;">₹<?php echo number_format($rec['price'], 2); ?></div>
                                        <a href="booking.php?package_id=<?php echo $rec['package_id']; ?>" class="btn btn-primary btn-sm">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        <?php endcode; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <h3 style="color: var(--danger-color);">⚠️ No Matches Found</h3>
                    <p><?php echo htmlspecialchars($rec_result['message'] ?? 'Could not retrieve recommendations at this moment.'); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Featured Packages Section -->
    <section class="py-60">
        <div class="text-center">
            <h2 class="section-title">Trending Travel Packages</h2>
            <p class="section-subtitle">Choose from our top-rated, all-inclusive vacation experiences</p>
        </div>
        
        <?php if (!empty($featured_packages)): ?>
            <div class="grid-3">
                <?php foreach ($featured_packages as $pkg): ?>
                    <div class="card">
                        <div class="card-img-wrapper">
                            <span class="card-weather-tag">★ Popular</span>
                            <!-- Placeholder image styled elegantly -->
                            <div style="background: linear-gradient(135deg, #2196f3 0%, #0d47a1 100%); width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 700;">
                                <?php echo htmlspecialchars($pkg['destination_name']); ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($pkg['title']); ?></h3>
                            <div class="card-location">📍 <?php echo htmlspecialchars($pkg['location']); ?></div>
                            <p class="card-text"><?php echo htmlspecialchars(substr($pkg['description'], 0, 120)) . '...'; ?></p>
                            
                            <div class="card-footer">
                                <div>
                                    <div class="card-price">₹<?php echo number_format($pkg['price'], 2); ?></div>
                                    <span class="card-duration">⏱️ <?php echo htmlspecialchars($pkg['duration_days']); ?> Days</span>
                                </div>
                                <a href="<?php echo BASE_URL; ?>booking.php?package_id=<?php echo $pkg['id']; ?>" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center">No featured packages available. Import the <code style="background-color: var(--border-color); padding: 4px; border-radius: 4px;">database.sql</code> file to see packages.</p>
        <?php endif; ?>
    </section>
</div>

<!-- 3D Interactive Card Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const card = document.getElementById('hero-tilt-card');
        if (card) {
            const container = card.closest('.perspective-container');
            
            container.addEventListener('mousemove', function(e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left - (rect.width / 2);
                const y = e.clientY - rect.top - (rect.height / 2);
                
                // Calculate rotation degree based on cursor offset (max 15 degrees)
                const rotateX = -(y / (rect.height / 2)) * 15;
                const rotateY = (x / (rect.width / 2)) * 15;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.03)`;
            });
            
            container.addEventListener('mouseleave', function() {
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1)';
            });
        }
    });
</script>

<?php
require_once 'includes/footer.php';
?>
