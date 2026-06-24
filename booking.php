<?php
// booking.php - Tour Booking Page
require_once 'includes/db.php';

// Force authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['reg_success'] = 'Please log in to book a package.';
    header("Location: login.php");
    exit;
}

require_once 'includes/header.php';

$package_id = isset($_GET['package_id']) ? intval($_GET['package_id']) : (isset($_POST['package_id']) ? intval($_POST['package_id']) : 0);

if ($package_id <= 0) {
    header("Location: packages.php");
    exit;
}

// Fetch package and destination details
try {
    $stmt = $pdo->prepare("SELECT p.*, d.name AS destination_name, d.location 
                           FROM packages p 
                           JOIN destinations d ON p.destination_id = d.id 
                           WHERE p.id = :id");
    $stmt->execute(['id' => $package_id]);
    $package = $stmt->fetch();
    
    if (!$package) {
        header("Location: packages.php");
        exit;
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_booking'])) {
    $travel_date = trim($_POST['travel_date']);
    $passengers = intval($_POST['passengers']);
    
    // Validation
    if (empty($travel_date) || $passengers <= 0) {
        $error = 'Please fill out all booking fields correctly.';
    } elseif (strtotime($travel_date) < strtotime('today')) {
        $error = 'Travel date cannot be in the past.';
    } else {
        try {
            // Calculate total price
            $total_price = $package['price'] * $passengers;
            $user_id = $_SESSION['user_id'];
            
            // Insert booking
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, package_id, booking_date, status, passengers, total_price) 
                                   VALUES (:user_id, :package_id, :booking_date, 'Pending', :passengers, :total_price)");
            
            $stmt->execute([
                'user_id'      => $user_id,
                'package_id'   => $package_id,
                'booking_date' => $travel_date,
                'passengers'   => $passengers,
                'total_price'  => $total_price
            ]);
            
            $_SESSION['booking_success'] = 'Your booking has been placed successfully! The admin will review and confirm it shortly.';
            header("Location: dashboard.php");
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <div class="text-center">
        <h1 class="section-title">Book Your Journey</h1>
        <p class="section-subtitle">Confirm details and specify traveler count to reserve your spot</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="booking-container py-20">
        <!-- Booking Form -->
        <div class="card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 24px; color: var(--primary-color);">Reservation Details</h3>
            
            <form action="booking.php" method="POST" class="auth-form" style="margin: 0; width: 100%;">
                <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                <input type="hidden" name="place_booking" value="1">
                
                <div class="form-group">
                    <label>Selected Tour Package</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($package['title']); ?>" disabled style="background-color: #f1f5f9; cursor: not-allowed; font-weight: 600;">
                </div>
                
                <div class="form-group">
                    <label>Destination & Location</label>
                    <input type="text" class="form-control" value="📍 <?php echo htmlspecialchars($package['destination_name']) . ' (' . htmlspecialchars($package['location']) . ')'; ?>" disabled style="background-color: #f1f5f9; cursor: not-allowed;">
                </div>
                
                <div class="form-group">
                    <label for="travel_date">Travel Date</label>
                    <input type="date" name="travel_date" id="travel_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_POST['travel_date']) ? htmlspecialchars($_POST['travel_date']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="passengers">Number of Passengers</label>
                    <input type="number" name="passengers" id="passengers" class="form-control" min="1" max="10" value="<?php echo isset($_POST['passengers']) ? intval($_POST['passengers']) : '1'; ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: auto; padding: 12px 30px; margin-top: 10px;">Confirm Booking</button>
            </form>
        </div>

        <!-- Pricing Summary Box -->
        <div class="summary-card">
            <h3 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-color);">Price Summary</h3>
            
            <div class="summary-row">
                <span>Duration</span>
                <strong><?php echo htmlspecialchars($package['duration_days']); ?> Days</strong>
            </div>
            
            <div class="summary-row">
                <span>Price (Per Person)</span>
                <strong>₹<span id="base-price"><?php echo number_format($package['price'], 2); ?></span></strong>
            </div>
            
            <div class="summary-row">
                <span>Passengers</span>
                <strong>x <span id="passenger-count">1</span></strong>
            </div>
            
            <div class="summary-row total">
                <span>Total Amount</span>
                <span style="color: var(--primary-light);">₹<span id="total-price"><?php echo number_format($package['price'], 2); ?></span></span>
            </div>
            
            <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 20px; line-height: 1.4;">
                * Local government taxes and accommodation services charges are fully included. Cancellation policies apply.
            </p>
        </div>
    </div>
</div>

<!-- Script to dynamically calculate price -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passengerInput = document.getElementById('passengers');
        const basePriceSpan = document.getElementById('base-price');
        const totalSpan = document.getElementById('total-price');
        const countSpan = document.getElementById('passenger-count');
        
        if (passengerInput && basePriceSpan && totalSpan && countSpan) {
            const basePrice = parseFloat(basePriceSpan.innerText.replace(/,/g, ''));
            
            passengerInput.addEventListener('input', function() {
                let passengers = parseInt(passengerInput.value);
                if (isNaN(passengers) || passengers <= 0) {
                    passengers = 1;
                }
                
                countSpan.innerText = passengers;
                const total = basePrice * passengers;
                totalSpan.innerText = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            });
        }
    });
</script>

<?php
require_once 'includes/footer.php';
?>
