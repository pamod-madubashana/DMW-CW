<?php
/**
 * Utility Functions
 * Contains helper functions for validation, formatting, and business logic
 */

require_once 'db.php';

// Validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate required field
function isNotEmpty($value) {
    return !empty(trim($value));
}

// Validate numeric value
function isNumeric($value) {
    return is_numeric($value);
}

// Get available copies of a book
function getAvailableCopies($book_id) {
    global $pdo;
    
    // Get total copies
    $stmt = $pdo->prepare("SELECT total_copies FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
    
    if (!$book) {
        return 0;
    }
    
    $total_copies = $book['total_copies'];
    
    // Count active reservations
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as active_count 
        FROM reservations 
        WHERE book_id = ? AND status = 'ACTIVE'
    ");
    $stmt->execute([$book_id]);
    $reservation_count = $stmt->fetch()['active_count'];
    
    return $total_copies - $reservation_count;
}

// Check if user has an active reservation for a book
function hasActiveReservation($user_id, $book_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM reservations 
        WHERE user_id = ? AND book_id = ? AND status = 'ACTIVE'
    ");
    $stmt->execute([$user_id, $book_id]);
    $result = $stmt->fetch();
    
    return $result['count'] > 0;
}

// Format date for display
function formatDate($date) {
    return date('M j, Y', strtotime($date));
}

// Sanitize user input
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// Get all categories
function getAllCategories() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Get featured books (top 6)
function getFeaturedBooks() {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT b.*, 
               (b.total_copies - COALESCE(r.reserved_count, 0)) as available_copies
        FROM books b
        LEFT JOIN (
            SELECT book_id, COUNT(*) as reserved_count
            FROM reservations
            WHERE status = 'ACTIVE'
            GROUP BY book_id
        ) r ON b.id = r.book_id
        ORDER BY b.created_at DESC
        LIMIT 6
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get all books with filters
function getBooks($filters = []) {
    global $pdo;
    
    $sql = "
        SELECT b.*, 
               (b.total_copies - COALESCE(r.reserved_count, 0)) as available_copies
        FROM books b
        LEFT JOIN (
            SELECT book_id, COUNT(*) as reserved_count
            FROM reservations
            WHERE status = 'ACTIVE'
            GROUP BY book_id
        ) r ON b.id = r.book_id
    ";
    
    $params = [];
    $conditions = [];
    
    if (!empty($filters['search'])) {
        $conditions[] = "(b.title LIKE ? OR b.author LIKE ? OR b.category LIKE ?)";
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    
    if (!empty($filters['category'])) {
        $conditions[] = "b.category = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['author'])) {
        $conditions[] = "b.author LIKE ?";
        $params[] = '%' . $filters['author'] . '%';
    }
    
    if (isset($filters['available_only']) && $filters['available_only']) {
        $sql .= "
            LEFT JOIN (
                SELECT book_id, COUNT(*) as reserved_count
                FROM reservations
                WHERE status = 'ACTIVE'
                GROUP BY book_id
            ) r2 ON b.id = r2.book_id
            WHERE (b.total_copies - COALESCE(r2.reserved_count, 0)) > 0
        ";
    } else {
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
    }
    
    $sql .= " ORDER BY b.title ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get book by ID
function getBookById($id) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT b.*, 
               (b.total_copies - COALESCE(r.reserved_count, 0)) as available_copies
        FROM books b
        LEFT JOIN (
            SELECT book_id, COUNT(*) as reserved_count
            FROM reservations
            WHERE status = 'ACTIVE'
            GROUP BY book_id
        ) r ON b.id = r.book_id
        WHERE b.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get user reservations
function getUserReservations($user_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT r.*, b.title, b.author, b.category, u.name as user_name
        FROM reservations r
        JOIN books b ON r.book_id = b.id
        JOIN users u ON r.user_id = u.id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Get pending book requests for admin
function getPendingRequests() {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT br.*, u.name as user_name, u.email as user_email
        FROM book_requests br
        JOIN users u ON br.user_id = u.id
        WHERE br.status = 'PENDING'
        ORDER BY br.created_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get active reservations for admin
function getActiveReservations() {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT r.*, b.title, b.author, u.name as user_name, u.email as user_email
        FROM reservations r
        JOIN books b ON r.book_id = b.id
        JOIN users u ON r.user_id = u.id
        WHERE r.status = 'ACTIVE'
        ORDER BY r.created_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

?>