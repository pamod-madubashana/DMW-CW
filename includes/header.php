<?php
/**
 * Header Template
 * Contains the common header and navigation for all pages
 */
require_once 'auth.php';

// Determine current page for active navigation
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>BookHaven Library</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/DMW-CW/assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/DMW-CW/assets/images/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/DMW-CW/assets/images/apple-touch-icon.png">
    <link rel="manifest" href="/DMW-CW/assets/images/site.webmanifest">
    
    <link rel="stylesheet" href="/DMW-CW/assets/css/style.css">
</head>
<body>
    <header class="glass">
        <div class="container">
            <nav class="nav">
                <div class="nav__inner">
                    <a href="index.php" class="nav__brand">📚 BookHaven</a>
                    <button class="nav__toggle" aria-label="Toggle navigation">☰</button>
                    <ul class="nav__links">
                        <li><a href="index.php" class="<?php echo ($current_page == 'index') ? 'active' : ''; ?>">Home</a></li>
                        <li><a href="books.php" class="<?php echo ($current_page == 'books') ? 'active' : ''; ?>">Books</a></li>
                        <li><a href="services.php" class="<?php echo ($current_page == 'services') ? 'active' : ''; ?>">Services</a></li>
                        <li><a href="about.php" class="<?php echo ($current_page == 'about') ? 'active' : ''; ?>">About</a></li>
                        <li><a href="contact.php" class="<?php echo ($current_page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
                        
                        <?php if (isLoggedIn()): ?>
                            <li><a href="my_reservations.php" class="<?php echo ($current_page == 'my_reservations') ? 'active' : ''; ?>">My Reservations</a></li>
                            <?php if (getCurrentUserRole() === 'ADMIN'): ?>
                                <li><a href="admin/" class="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) ? 'active' : ''; ?>">Admin Dashboard</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <!-- Right-aligned auth section -->
                        <li class="nav__auth">
                            <?php if (isLoggedIn()): ?>
                                <a href="logout.php" class="btn btn-outline btn-sm">Logout (<?php echo htmlspecialchars($_SESSION['name']); ?>)</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-sm">Login</a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    
    <main class="container">