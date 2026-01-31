<?php
/**
 * Books Page
 * Displays all books with search and filtering capabilities
 */
$page_title = "All Books";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$author = isset($_GET['author']) ? trim($_GET['author']) : '';
$available_only = isset($_GET['available_only']) ? (bool)$_GET['available_only'] : false;

// Prepare filters
$filters = [];
if ($search) $filters['search'] = $search;
if ($category) $filters['category'] = $category;
if ($author) $filters['author'] = $author;
if ($available_only) $filters['available_only'] = true;

// Get books based on filters
$books = getBooks($filters);
$categories = getAllCategories();
?>

<h1>All Books</h1>

<!-- Filters -->
<div class="filters">
    <h3>Filter Books</h3>
    <form method="GET" class="filter-row">
        <div class="filter-item">
            <label for="search" class="form-label">Search</label>
            <input type="text" id="search" name="search" class="form-control" 
                   value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Title, author, or category...">
        </div>
        
        <div class="filter-item">
            <label for="categoryFilter" class="form-label">Category</label>
            <select id="categoryFilter" name="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                            <?php echo ($category == $cat) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-item">
            <label for="author" class="form-label">Author</label>
            <input type="text" id="author" name="author" class="form-control" 
                   value="<?php echo htmlspecialchars($author); ?>" 
                   placeholder="Author name...">
        </div>
        
        <div class="filter-item">
            <label class="form-label">&nbsp;</label>
            <div>
                <input type="checkbox" id="availableOnly" name="available_only" value="1" 
                       <?php echo $available_only ? 'checked' : ''; ?>>
                <label for="availableOnly">Available only</label>
            </div>
        </div>
        
        <div class="filter-item">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary">Apply Filters</button>
        </div>
    </form>
</div>

<!-- Results -->
<div class="results-info">
    <h3>Results (<?php echo count($books); ?> books found)</h3>
</div>

<?php if (!empty($books)): ?>
<div class="grid">
    <?php foreach ($books as $book): ?>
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
<?php else: ?>
<div class="alert alert-info">
    <p>No books found matching your criteria.</p>
    <?php if ($search || $category || $author || $available_only): ?>
        <p><a href="books.php" class="btn btn-secondary">Clear Filters</a></p>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>