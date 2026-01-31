<?php
/**
 * Admin Dashboard
 * Main admin page with overview and quick links
 */
$page_title = "Admin Dashboard";
require_once '../includes/header.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Get statistics
global $pdo;

$stmt = $pdo->query("SELECT COUNT(*) as count FROM books");
$total_books = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$total_users = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'ACTIVE'");
$active_reservations = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM book_requests WHERE status = 'PENDING'");
$pending_requests = $stmt->fetch()['count'];
?>

<h1>Admin Dashboard</h1>

<div class="admin-dashboard">
    <aside class="sidebar">
        <h3>Navigation</h3>
        <ul>
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="books.php">Manage Books</a></li>
            <li><a href="reservations.php">Manage Reservations</a></li>
            <li><a href="requests.php">Manage Requests</a></li>
            <li><a href="../index.php">Visit Site</a></li>
        </ul>
    </aside>
    
    <div class="dashboard-content">
        <div class="grid">
            <div class="card">
                <div class="card-content">
                    <h3>Total Books</h3>
                    <p class="stat-number"><?php echo $total_books; ?></p>
                    <p><a href="books.php" class="btn btn-primary">View Books</a></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3>Total Users</h3>
                    <p class="stat-number"><?php echo $total_users; ?></p>
                    <p><a href="#" class="btn btn-primary">View Users</a></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3>Active Reservations</h3>
                    <p class="stat-number"><?php echo $active_reservations; ?></p>
                    <p><a href="reservations.php" class="btn btn-primary">View Reservations</a></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3>Pending Requests</h3>
                    <p class="stat-number"><?php echo $pending_requests; ?></p>
                    <p><a href="requests.php" class="btn btn-primary">View Requests</a></p>
                </div>
            </div>
        </div>
        
        <div class="content-section">
            <h2>Recent Activity</h2>
            
            <h3>Recent Book Requests</h3>
            <?php
            $recent_requests = getPendingRequests();
            if (!empty($recent_requests)):
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($recent_requests, 0, 5) as $request): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['title']); ?></td>
                                <td><?php echo htmlspecialchars($request['author']); ?></td>
                                <td><?php echo formatDate($request['created_at']); ?></td>
                                <td><a href="requests.php" class="btn btn-primary">Review</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No pending book requests.</p>
            <?php endif; ?>
            
            <h3>Active Reservations</h3>
            <?php
            $active_reservations_list = getActiveReservations();
            if (!empty($active_reservations_list)):
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Book</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($active_reservations_list, 0, 5) as $reservation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['title']); ?> by <?php echo htmlspecialchars($reservation['author']); ?></td>
                                <td><?php echo formatDate($reservation['created_at']); ?></td>
                                <td><a href="reservations.php" class="btn btn-primary">Manage</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No active reservations.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>