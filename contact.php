<?php
// contact.php - Contact Us Form
require_once 'includes/db.php';
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
            $stmt->execute([
                'name'    => $name,
                'email'   => $email,
                'subject' => $subject,
                'message' => $message
            ]);
            $success = 'Thank you for reaching out! Your inquiry has been submitted and our team will get back to you shortly.';
            
            // Clear post values on success
            $name = $email = $subject = $message = '';
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <div class="text-center">
        <h1 class="section-title">Contact Us</h1>
        <p class="section-subtitle">Have questions? Send us a message and we will respond as soon as possible</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="contact-container py-20">
        <!-- Contact Information Info Card -->
        <div class="contact-info-card">
            <div>
                <h2>Office Details</h2>
                <p style="opacity: 0.85; margin-bottom: 30px;">Feel free to drop by our main corporate branch or contact us via email or phone at any time.</p>
                
                <div class="info-item">
                    <span class="info-icon">📍</span>
                    <div>
                        <h4 style="font-weight: 600;">Main Address</h4>
                        <p style="font-size: 0.9rem; opacity: 0.85;">Dholka, Ahmedabad, Gujarat, India</p>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">📞</span>
                    <div>
                        <h4 style="font-weight: 600;">Phone Number</h4>
                        <p style="font-size: 0.9rem; opacity: 0.85;">+91 7600295310</p>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">✉️</span>
                    <div>
                        <h4 style="font-weight: 600;">Email Helpdesk</h4>
                        <p style="font-size: 0.9rem; opacity: 0.85;">rathodjayveer511@gmail.com</p>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px; font-size: 0.85rem; opacity: 0.8;">
                Response Time: Within 24-48 Business Hours
            </div>
        </div>

        <!-- Contact Form Card -->
        <div class="card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 24px; color: var(--primary-color);">Send Us A Message</h3>
            
            <form action="contact.php" method="POST" class="auth-form" style="margin: 0; width: 100%;">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" class="form-control" value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea name="message" id="message" rows="5" class="form-control" style="resize: vertical; font-family: inherit;" required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: auto; padding: 12px 30px;">Submit Message</button>
            </form>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
