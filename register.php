<?php
/**
 * Registration Page
 * Handles user registration
 */
$page_title = "Register";
require_once 'includes/header.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$message = '';
$error = '';

// Handle registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (!isValidEmail($email)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered. Please use a different email or login.";
        } else {
            // Register the user
            try {
                if (register($name, $email, $password)) {
                    // Redirect to login page after successful registration
                    header("Location: login.php?registered=success");
                    exit();
                } else {
                    $error = "Registration failed. Please try again.";
                }
            } catch (Exception $e) {
                $error = "Registration error: " . $e->getMessage();
            }
        }
    }
}
?>

<h1>Create an Account</h1>

<div class="content-section" style="max-width: 500px; margin: 0 auto;">
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="post" data-validate="true">
        <div class="form-group">
            <label for="name" class="form-label">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" 
                   data-validate="required" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                   placeholder="Enter your full name">
        </div>
        
        <div class="form-group">
            <label for="email" class="form-label">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" 
                   data-validate="required,email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                   placeholder="Enter your email address">
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">Password *</label>
            <input type="password" id="password" name="password" class="form-control" 
                   data-validate="required" placeholder="Enter a password (at least 6 characters)">
        </div>
        
        <div class="form-group">
            <label for="confirm_password" class="form-label">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                   data-validate="required" placeholder="Confirm your password">
        </div>
        
        <button type="submit" name="register" class="btn btn-primary">Register</button>
    </form>
    
    <p style="margin-top: 1rem;">Already have an account? <a href="login.php">Login here</a>.</p>
    <p><a href="index.php">Back to Home</a></p>
</div>

<?php require_once 'includes/footer.php'; ?>