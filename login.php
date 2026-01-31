<?php
/**
 * Login Page
 * Handles user authentication
 */
$page_title = "Login";
require_once 'includes/header.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

// Check if user just registered
if (isset($_GET['registered']) && $_GET['registered'] === 'success') {
    $message = 'Registration successful! You can now log in with your credentials.';
} else {
    $message = '';
}

$error = '';

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']);
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } elseif (!isValidEmail($email)) {
        $error = "Please enter a valid email address.";
    } else {
        // Attempt login
        try {
            if (login($email, $password)) {
                // Redirect to intended page or home
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header("Location: $redirect");
                exit();
            } else {
                $error = "Invalid email or password. Please try again.";
            }
        } catch (Exception $e) {
            $error = "Login error: " . $e->getMessage();
        }
    }
}
?>

<h1>Login to Your Account</h1>

<div class="content-section" style="max-width: 500px; margin: 0 auto;">
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="post" data-validate="true">
        <div class="form-group">
            <label for="email" class="form-label">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" 
                   data-validate="required,email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                   placeholder="Enter your email address">
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">Password *</label>
            <input type="password" id="password" name="password" class="form-control" 
                   data-validate="required" placeholder="Enter your password">
        </div>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="remember_me"> Remember me
            </label>
        </div>
        
        <button type="submit" name="login" class="btn btn-primary">Login</button>
    </form>
    
    <p style="margin-top: 1rem;">Don't have an account? <a href="register.php">Register here</a>.</p>
    <p><a href="index.php">Back to Home</a></p>
</div>

<?php require_once 'includes/footer.php'; ?>