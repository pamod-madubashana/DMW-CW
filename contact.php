<?php
/**
 * Contact Page
 * Contact form with validation and saving to database
 */
$page_title = "Contact";
require_once 'includes/header.php';

$message = '';
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact_message = trim($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($contact_message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Save to database
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $contact_message])) {
            $message = "Thank you for contacting us! We'll get back to you soon.";
            // Clear form values
            $name = $email = $contact_message = '';
        } else {
            $error = "Failed to send your message. Please try again.";
        }
    }
}
?>

<h1>Contact Us</h1>

<div class="content-section">
    <h2>Get in Touch</h2>
    <p>Have questions, suggestions, or feedback? Reach out to us using the form below or through our contact information.</p>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="grid">
        <div class="card">
            <div class="card-content">
                <h3>Contact Information</h3>
                <p><strong>Address:</strong> 123 Library Street, Knowledge City, KC 12345</p>
                <p><strong>Phone:</strong> (123) 456-7890</p>
                <p><strong>Email:</strong> info@bookhaven-library.com</p>
                <p><strong>Hours:</strong> Mon-Fri: 9AM-8PM, Sat: 10AM-6PM, Sun: 12PM-5PM</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-content">
                <h3>Send us a Message</h3>
                <form method="post" data-validate="true">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               data-validate="required" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               data-validate="required,email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">Message *</label>
                        <textarea id="message" name="message" rows="5" class="form-control" 
                                  data-validate="required"><?php echo isset($contact_message) ? htmlspecialchars($contact_message) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" name="submit_contact" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>