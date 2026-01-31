<?php
/**
 * Admin Reservations Management
 * View and manage reservations
 */
$page_title = "Manage Reservations";
require_once '../includes/header.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'reject_reservation') {
        $reservation_id = (int)$_POST['reservation_id'];
        $reason = trim($_POST['reason']);
        
        if (empty($reason)) {
            $error = "Rejection reason is required.";
        } else {
            global $pdo;
            $stmt = $pdo->prepare("UPDATE reservations SET status = 'REJECTED', reason = ? WHERE id = ?");
            if ($stmt->execute([$reason, $reservation_id])) {
                $message = "Reservation rejected successfully.";
            } else {
                $error = "Failed to reject reservation. Please try again.";
            }
        }
    }
}

// Get all active reservations
global $pdo;
$stmt = $pdo->query("
    SELECT r.*, b.title, b.author, b.category, u.name as user_name, u.email as user_email
    FROM reservations r
    JOIN books b ON r.book_id = b.id
    JOIN users u ON r.user_id = u.id
    WHERE r.status = 'ACTIVE'
    ORDER BY r.created_at DESC
");
$active_reservations = $stmt->fetchAll();
?>

<h1>Manage Reservations</h1>

<div class="admin-dashboard">
    <aside class="sidebar">
        <h3>Navigation</h3>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="books.php">Manage Books</a></li>
            <li><a href="reservations.php" class="active">Manage Reservations</a></li>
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
        
        <!-- Active Reservations -->
        <div class="content-section">
            <h2>Active Reservations</h2>
            
            <?php if (!empty($active_reservations)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Book</th>
                                <th>Category</th>
                                <th>Email</th>
                                <th>Date Reserved</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($active_reservations as $reservation): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reservation['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['title']); ?> by <?php echo htmlspecialchars($reservation['author']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['category']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['user_email']); ?></td>
                                    <td><?php echo formatDate($reservation['created_at']); ?></td>
                                    <td>
                                        <button class="btn btn-danger" onclick="showRejectForm(<?php echo $reservation['id']; ?>)">Reject</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No active reservations.</p>
            <?php endif; ?>
        </div>
        
        <!-- Past Reservations -->
        <div class="content-section">
            <h2>Past Reservations</h2>
            
            <?php
            // Get past reservations
            $stmt = $pdo->query("
                SELECT r.*, b.title, b.author, b.category, u.name as user_name, u.email as user_email
                FROM reservations r
                JOIN books b ON r.book_id = b.id
                JOIN users u ON r.user_id = u.id
                WHERE r.status != 'ACTIVE'
                ORDER BY r.created_at DESC
                LIMIT 20
            ");
            $past_reservations = $stmt->fetchAll();
            ?>
            
            <?php if (!empty($past_reservations)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Book</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date Reserved</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($past_reservations as $reservation): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reservation['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['title']); ?> by <?php echo htmlspecialchars($reservation['author']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['category']); ?></td>
                                    <td><span class="status-<?php echo strtolower($reservation['status']); ?>"><?php echo $reservation['status']; ?></span></td>
                                    <td><?php echo formatDate($reservation['created_at']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['reason'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No past reservations.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Reject Reservation Modal -->
<div id="rejectModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4);">
    <div style="background-color: white; margin: 15% auto; padding: 20px; border-radius: 8px; width: 80%; max-width: 600px;">
        <h3>Reject Reservation</h3>
        <form method="post" data-validate="true">
            <input type="hidden" name="action" value="reject_reservation">
            <input type="hidden" id="reject_reservation_id" name="reservation_id" value="">
            
            <div class="form-group">
                <label for="reject_reason" class="form-label">Rejection Reason *</label>
                <textarea id="reject_reason" name="reason" rows="4" class="form-control" 
                          data-validate="required" placeholder="Enter the reason for rejecting this reservation"></textarea>
            </div>
            
            <button type="submit" class="btn btn-danger">Reject Reservation</button>
            <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Cancel</button>
        </form>
    </div>
</div>

<script>
function showRejectForm(id) {
    document.getElementById('reject_reservation_id').value = id;
    document.getElementById('rejectModal').style.display = 'block';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    var modal = document.getElementById('rejectModal');
    if (event.target === modal) {
        closeRejectModal();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>