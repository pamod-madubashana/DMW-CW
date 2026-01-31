<?php
/**
 * Header Template
 * Contains the common header and navigation for all pages
 */
require_once 'auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>BookHaven Library</title>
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
                        <li><a href="index.php">Home</a></li>
                        <li><a href="books.php">Books</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        
                        <?php if (isLoggedIn()): ?>
                            <li><a href="my_reservations.php">My Reservations</a></li>
                            <?php if (getCurrentUserRole() === 'ADMIN'): ?>
                                <li><a href="admin/">Admin Dashboard</a></li>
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