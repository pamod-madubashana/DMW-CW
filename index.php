<?php
/**
 * Home Page
 * Displays hero section, featured books, and quick links
 */
$page_title = "Home";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get featured books (top 6)
$featured_books = getFeaturedBooks();
?>

<div class="hero">
    <h1>Welcome to BookHaven Library</h1>
    <p>Your gateway to knowledge, imagination, and endless possibilities</p>
    
    <div class="search-container">
        <form action="books.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search for books, authors, or categories..." class="search-input">
            <button type="submit" class="search-btn">Search</button>
        </form>
    </div>
</div>

<div class="quick-links">
    <h2>Quick Links</h2>
    <div class="grid">
        <div class="card">
            <div class="card-content">
                <h3><a href="books.php" class="btn btn-primary">Browse All Books</a></h3>
                <p>Explore our extensive collection of books across various genres.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-content">
                <h3><a href="services.php" class="btn btn-primary">Library Services</a></h3>
                <p>Learn about borrowing, membership, and other library services.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-content">
                <h3><a href="request.php" class="btn btn-primary">Request a Book</a></h3>
                <p>Can't find what you're looking for? Request it here.</p>
            </div>
        </div>
    </div>
</div>

<div class="featured-books">
    <h2>Featured Books</h2>
    <div class="grid">
        <?php foreach ($featured_books as $book): ?>
        <div class="card">
            <div class="card-content">
                <h3 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                <p class="card-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                <span class="card-category"><?php echo htmlspecialchars($book['category']); ?></span>
                
                <?php if ($book['available_copies'] > 0): ?>
                    <span class="availability-badge available"><?php echo $book['available_copies']; ?> available</span>
                <?php else: ?>
                    <span class="availability-badge unavailable">Not available</span>
                <?php endif; ?>
                
                <div class="card-actions">
                    <a href="book.php?id=<?php echo $book['id']; ?>" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($featured_books)): ?>
    <div class="alert alert-info">
        <p>No featured books available at the moment.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>