<?php
/**
 * Admin Books Management
 * CRUD operations for books
 */
$page_title = "Manage Books";
require_once '../includes/header.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_book':
                // Validate input
                $title = trim($_POST['title']);
                $author = trim($_POST['author']);
                $category = trim($_POST['category']);
                $isbn = trim($_POST['isbn']);
                $description = trim($_POST['description']);
                $total_copies = (int)$_POST['total_copies'];
                
                if (empty($title) || empty($author) || empty($category)) {
                    $error = "Title, author, and category are required.";
                } elseif ($total_copies < 0) {
                    $error = "Total copies must be a positive number.";
                } else {
                    global $pdo;
                    $stmt = $pdo->prepare("INSERT INTO books (title, author, category, isbn, description, total_copies) VALUES (?, ?, ?, ?, ?, ?)");
                    if ($stmt->execute([$title, $author, $category, $isbn, $description, $total_copies])) {
                        $message = "Book added successfully.";
                    } else {
                        $error = "Failed to add book. Please try again.";
                    }
                }
                break;
                
            case 'edit_book':
                // Validate input
                $book_id = (int)$_POST['book_id'];
                $title = trim($_POST['title']);
                $author = trim($_POST['author']);
                $category = trim($_POST['category']);
                $isbn = trim($_POST['isbn']);
                $description = trim($_POST['description']);
                $total_copies = (int)$_POST['total_copies'];
                
                if (empty($title) || empty($author) || empty($category)) {
                    $error = "Title, author, and category are required.";
                } elseif ($total_copies < 0) {
                    $error = "Total copies must be a positive number.";
                } else {
                    global $pdo;
                    $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, category=?, isbn=?, description=?, total_copies=? WHERE id=?");
                    if ($stmt->execute([$title, $author, $category, $isbn, $description, $total_copies, $book_id])) {
                        $message = "Book updated successfully.";
                    } else {
                        $error = "Failed to update book. Please try again.";
                    }
                }
                break;
                
            case 'delete_book':
                $book_id = (int)$_POST['book_id'];
                
                global $pdo;
                $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
                if ($stmt->execute([$book_id])) {
                    $message = "Book deleted successfully.";
                } else {
                    $error = "Failed to delete book. Please try again.";
                }
                break;
        }
    }
}

// Get all books
global $pdo;
$stmt = $pdo->query("
    SELECT b.*, 
           (b.total_copies - COALESCE(r.reserved_count, 0)) as available_copies
    FROM books b
    LEFT JOIN (
        SELECT book_id, COUNT(*) as reserved_count
        FROM reservations
        WHERE status = 'ACTIVE'
        GROUP BY book_id
    ) r ON b.id = r.book_id
    ORDER BY b.title ASC
");
$books = $stmt->fetchAll();
?>

<h1>Manage Books</h1>

<div class="admin-dashboard">
    <aside class="sidebar">
        <h3>Navigation</h3>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="books.php" class="active">Manage Books</a></li>
            <li><a href="reservations.php">Manage Reservations</a></li>
            <li><a href="requests.php">Manage Requests</a></li>
            <li><a href="../index.php">Visit Site</a></li>
        </ul>
    </aside>
    
    <div class="dashboard-content">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Add Book Form -->
        <div class="content-section">
            <h2>Add New Book</h2>
            <form method="post" data-validate="true">
                <input type="hidden" name="action" value="add_book">
                
                <div class="form-group">
                    <label for="title" class="form-label">Title *</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           data-validate="required" value="<?php echo isset($_POST['title']) && $_POST['action'] === 'add_book' ? htmlspecialchars($_POST['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="author" class="form-label">Author *</label>
                    <input type="text" id="author" name="author" class="form-control" 
                           data-validate="required" value="<?php echo isset($_POST['author']) && $_POST['action'] === 'add_book' ? htmlspecialchars($_POST['author']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="category" class="form-label">Category *</label>
                    <input type="text" id="category" name="category" class="form-control" 
                           data-validate="required" value="<?php echo isset($_POST['category']) && $_POST['action'] === 'add_book' ? htmlspecialchars($_POST['category']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" id="isbn" name="isbn" class="form-control" 
                           value="<?php echo isset($_POST['isbn']) && $_POST['action'] === 'add_book' ? htmlspecialchars($_POST['isbn']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control"><?php echo isset($_POST['description']) && $_POST['action'] === 'add_book' ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="total_copies" class="form-label">Total Copies *</label>
                    <input type="number" id="total_copies" name="total_copies" class="form-control" 
                           data-validate="required,positive" min="0" value="<?php echo isset($_POST['total_copies']) && $_POST['action'] === 'add_book' ? htmlspecialchars($_POST['total_copies']) : '1'; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">Add Book</button>
            </form>
        </div>
        
        <!-- Books List -->
        <div class="content-section">
            <h2>Book Inventory</h2>
            
            <?php if (!empty($books)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>ISBN</th>
                                <th>Total Copies</th>
                                <th>Available</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                    <td><?php echo htmlspecialchars($book['category']); ?></td>
                                    <td><?php echo htmlspecialchars($book['isbn'] ?? 'N/A'); ?></td>
                                    <td><?php echo $book['total_copies']; ?></td>
                                    <td><?php echo $book['available_copies']; ?></td>
                                    <td>
                                        <button class="btn btn-secondary" onclick="showEditForm(<?php echo $book['id']; ?>, '<?php echo addslashes(htmlspecialchars($book['title'])); ?>', '<?php echo addslashes(htmlspecialchars($book['author'])); ?>', '<?php echo addslashes(htmlspecialchars($book['category'])); ?>', '<?php echo addslashes(htmlspecialchars($book['isbn'] ?? '')); ?>', '<?php echo addslashes(htmlspecialchars($book['description'] ?? '')); ?>', <?php echo $book['total_copies']; ?>)">Edit</button>
                                        
                                        <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                            <input type="hidden" name="action" value="delete_book">
                                            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No books in the inventory.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Book Modal -->
<div id="editModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4);">
    <div style="background-color: white; margin: 15% auto; padding: 20px; border-radius: 8px; width: 80%; max-width: 600px;">
        <h3>Edit Book</h3>
        <form method="post" data-validate="true">
            <input type="hidden" name="action" value="edit_book">
            <input type="hidden" id="edit_book_id" name="book_id" value="">
            
            <div class="form-group">
                <label for="edit_title" class="form-label">Title *</label>
                <input type="text" id="edit_title" name="title" class="form-control" 
                       data-validate="required">
            </div>
            
            <div class="form-group">
                <label for="edit_author" class="form-label">Author *</label>
                <input type="text" id="edit_author" name="author" class="form-control" 
                       data-validate="required">
            </div>
            
            <div class="form-group">
                <label for="edit_category" class="form-label">Category *</label>
                <input type="text" id="edit_category" name="category" class="form-control" 
                       data-validate="required">
            </div>
            
            <div class="form-group">
                <label for="edit_isbn" class="form-label">ISBN</label>
                <input type="text" id="edit_isbn" name="isbn" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="edit_description" class="form-label">Description</label>
                <textarea id="edit_description" name="description" rows="3" class="form-control"></textarea>
            </div>
            
            <div class="form-group">
                <label for="edit_total_copies" class="form-label">Total Copies *</label>
                <input type="number" id="edit_total_copies" name="total_copies" class="form-control" 
                       data-validate="required,positive" min="0">
            </div>
            
            <button type="submit" class="btn btn-primary">Update Book</button>
            <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
        </form>
    </div>
</div>

<script>
function showEditForm(id, title, author, category, isbn, description, totalCopies) {
    document.getElementById('edit_book_id').value = id;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_author').value = author;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_isbn').value = isbn;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_total_copies').value = totalCopies;
    
    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    var modal = document.getElementById('editModal');
    if (event.target === modal) {
        closeEditModal();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>