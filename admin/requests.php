<?php
/**
 * Admin Requests Management
 * View and manage book requests
 */
$page_title = "Manage Requests";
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
            case 'approve_request':
                $request_id = (int)$_POST['request_id'];
                $admin_reason = trim($_POST['admin_reason']);
                $add_as_book = isset($_POST['add_as_book']);
                
                global $pdo;
                
                // Update request status
                $stmt = $pdo->prepare("UPDATE book_requests SET status = 'APPROVED', admin_reason = ? WHERE id = ?");
                if ($stmt->execute([$admin_reason, $request_id])) {
                    // If requested, add as a new book
                    if ($add_as_book) {
                        // Get request details
                        $req_stmt = $pdo->prepare("SELECT title, author, isbn, user_id FROM book_requests WHERE id = ?");
                        $req_stmt->execute([$request_id]);
                        $request = $req_stmt->fetch();
                        
                        if ($request) {
                            // Insert as new book with 1 copy by default
                            $book_stmt = $pdo->prepare("INSERT INTO books (title, author, category, isbn, description, total_copies) VALUES (?, ?, 'Requested', ?, ?, 1)");
                            $book_stmt->execute([
                                $request['title'],
                                $request['author'],
                                $request['isbn'],
                                "Added from user request (ID: $request_id)"
                            ]);
                        }
                    }
                    
                    $message = "Request approved successfully.";
                } else {
                    $error = "Failed to approve request. Please try again.";
                }
                break;
                
            case 'reject_request':
                $request_id = (int)$_POST['request_id'];
                $admin_reason = trim($_POST['admin_reason']);
                
                global $pdo;
                $stmt = $pdo->prepare("UPDATE book_requests SET status = 'REJECTED', admin_reason = ? WHERE id = ?");
                if ($stmt->execute([$admin_reason, $request_id])) {
                    $message = "Request rejected successfully.";
                } else {
                    $error = "Failed to reject request. Please try again.";
                }
                break;
        }
    }
}

// Get all pending requests
global $pdo;
$stmt = $pdo->query("
    SELECT br.*, u.name as user_name, u.email as user_email
    FROM book_requests br
    JOIN users u ON br.user_id = u.id
    WHERE br.status = 'PENDING'
    ORDER BY br.created_at DESC
");
$pending_requests = $stmt->fetchAll();

// Get all processed requests
$stmt = $pdo->query("
    SELECT br.*, u.name as user_name, u.email as user_email
    FROM book_requests br
    JOIN users u ON br.user_id = u.id
    WHERE br.status != 'PENDING'
    ORDER BY br.created_at DESC
    LIMIT 20
");
$processed_requests = $stmt->fetchAll();
?>

<h1>Manage Book Requests</h1>

<div class="admin-dashboard">
    <aside class="sidebar">
        <h3>Navigation</h3>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="books.php">Manage Books</a></li>
            <li><a href="reservations.php">Manage Reservations</a></li>
            <li><a href="requests.php" class="active">Manage Requests</a></li>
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
        
        <!-- Pending Requests -->
        <div class="content-section">
            <h2>Pending Requests</h2>
            
            <?php if (!empty($pending_requests)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>ISBN</th>
                                <th>Reason</th>
                                <th>Date Requested</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_requests as $request): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['title']); ?></td>
                                    <td><?php echo htmlspecialchars($request['author']); ?></td>
                                    <td><?php echo htmlspecialchars($request['isbn'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars(substr($request['reason'], 0, 50)) . (strlen($request['reason']) > 50 ? '...' : ''); ?></td>
                                    <td><?php echo formatDate($request['created_at']); ?></td>
                                    <td>
                                        <button class="btn btn-success" onclick="showApproveForm(<?php echo $request['id']; ?>, '<?php echo addslashes(htmlspecialchars($request['title'])); ?>', '<?php echo addslashes(htmlspecialchars($request['author'])); ?>')">Approve</button>
                                        <button class="btn btn-danger" onclick="showRejectForm(<?php echo $request['id']; ?>, '<?php echo addslashes(htmlspecialchars($request['title'])); ?>', '<?php echo addslashes(htmlspecialchars($request['author'])); ?>')">Reject</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No pending requests.</p>
            <?php endif; ?>
        </div>
        
        <!-- Processed Requests -->
        <div class="content-section">
            <h2>Processed Requests</h2>
            
            <?php if (!empty($processed_requests)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Admin Reason</th>
                                <th>Date Processed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($processed_requests as $request): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['title']); ?></td>
                                    <td><?php echo htmlspecialchars($request['author']); ?></td>
                                    <td><span class="status-<?php echo strtolower($request['status']); ?>"><?php echo $request['status']; ?></span></td>
                                    <td><?php echo htmlspecialchars($request['admin_reason'] ?? 'N/A'); ?></td>
                                    <td><?php echo formatDate($request['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No processed requests yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Approve Request Modal -->
<div id="approveModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4);">
    <div style="background-color: white; margin: 10% auto; padding: 20px; border-radius: 8px; width: 80%; max-width: 600px;">
        <h3>Approve Request</h3>
        <form method="post" data-validate="true">
            <input type="hidden" name="action" value="approve_request">
            <input type="hidden" id="approve_request_id" name="request_id" value="">
            
            <div class="form-group">
                <label class="form-label">Book to Approve:</label>
                <p id="approve_book_info"></p>
            </div>
            
            <div class="form-group">
                <label for="approve_admin_reason" class="form-label">Admin Notes (Optional)</label>
                <textarea id="approve_admin_reason" name="admin_reason" rows="3" class="form-control" 
                          placeholder="Add any notes about this approval"></textarea>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="add_as_book" value="1"> Add this book to the library collection
                </label>
                <small class="form-text">If checked, this book will be added to the books inventory with 1 copy.</small>
            </div>
            
            <button type="submit" class="btn btn-success">Approve Request</button>
            <button type="button" class="btn btn-secondary" onclick="closeApproveModal()">Cancel</button>
        </form>
    </div>
</div>

<!-- Reject Request Modal -->
<div id="rejectModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4);">
    <div style="background-color: white; margin: 10% auto; padding: 20px; border-radius: 8px; width: 80%; max-width: 600px;">
        <h3>Reject Request</h3>
        <form method="post" data-validate="true">
            <input type="hidden" name="action" value="reject_request">
            <input type="hidden" id="reject_request_id" name="request_id" value="">
            
            <div class="form-group">
                <label class="form-label">Book to Reject:</label>
                <p id="reject_book_info"></p>
            </div>
            
            <div class="form-group">
                <label for="reject_admin_reason" class="form-label">Rejection Reason *</label>
                <textarea id="reject_admin_reason" name="admin_reason" rows="4" class="form-control" 
                          data-validate="required" placeholder="Enter the reason for rejecting this request"></textarea>
            </div>
            
            <button type="submit" class="btn btn-danger">Reject Request</button>
            <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Cancel</button>
        </form>
    </div>
</div>

<script>
function showApproveForm(id, title, author) {
    document.getElementById('approve_request_id').value = id;
    document.getElementById('approve_book_info').textContent = title + ' by ' + author;
    document.getElementById('approveModal').style.display = 'block';
}

function closeApproveModal() {
    document.getElementById('approveModal').style.display = 'none';
}

function showRejectForm(id, title, author) {
    document.getElementById('reject_request_id').value = id;
    document.getElementById('reject_book_info').textContent = title + ' by ' + author;
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

// Close modals when clicking outside of them
window.onclick = function(event) {
    var approveModal = document.getElementById('approveModal');
    var rejectModal = document.getElementById('rejectModal');
    
    if (event.target === approveModal) {
        closeApproveModal();
    }
    
    if (event.target === rejectModal) {
        closeRejectModal();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>