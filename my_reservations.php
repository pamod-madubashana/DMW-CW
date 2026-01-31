<?php
/**
 * My Reservations Page
 * Shows current and past reservations for logged-in users
 */
$page_title = "My Reservations";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php?redirect=my_reservations.php");
    exit();
}

$user_id = getCurrentUserId();
$reservations = getUserReservations($user_id);

$message = '';
$error = '';

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel_reservation') {
    $reservation_id = (int)$_POST['reservation_id'];
    
    // Verify that the reservation belongs to the current user
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, user_id FROM reservations WHERE id = ? AND user_id = ?");
    $stmt->execute([$reservation_id, $user_id]);
    $reservation = $stmt->fetch();
    
    if ($reservation) {
        // Update reservation status to cancelled
        $stmt = $pdo->prepare("UPDATE reservations SET status = 'CANCELLED' WHERE id = ?");
        if ($stmt->execute([$reservation_id])) {
            $message = "Reservation cancelled successfully.";
            // Refresh reservations
            $reservations = getUserReservations($user_id);
        } else {
            $error = "Failed to cancel reservation. Please try again.";
        }
    } else {
        $error = "Invalid reservation or unauthorized access.";
    }
}
?>

<h1>My Reservations</h1>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="content-section">
    <h2>Current Reservations</h2>
    
    <?php
    $current_reservations = array_filter($reservations, function($r) {
        return $r['status'] === 'ACTIVE';
    });
    ?>
    
    <?php if (!empty($current_reservations)): ?>
        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date Reserved</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($current_reservations as $reservation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['title']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['author']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['category']); ?></td>
                        <td><span class="status-<?php echo strtolower($reservation['status']); ?>"><?php echo $reservation['status']; ?></span></td>
                        <td><?php echo formatDate($reservation['created_at']); ?></td>
                        <td>
                            <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this reservation?');">
                                <input type="hidden" name="action" value="cancel_reservation">
                                <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                <button type="submit" class="btn btn-danger">Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have no active reservations.</p>
    <?php endif; ?>
</div>

<div class="content-section">
    <h2>Past Reservations</h2>
    
    <?php
    $past_reservations = array_filter($reservations, function($r) {
        return $r['status'] !== 'ACTIVE';
    });
    ?>
    
    <?php if (!empty($past_reservations)): ?>
        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date Reserved</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($past_reservations as $reservation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['title']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['author']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['category']); ?></td>
                        <td><span class="status-<?php echo strtolower($reservation['status']); ?>"><?php echo $reservation['status']; ?></span></td>
                        <td><?php echo formatDate($reservation['created_at']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['reason'] ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have no past reservations.</p>
    <?php endif; ?>
</div>

<p><a href="index.php" class="btn btn-secondary">Back to Home</a></p>

<?php require_once 'includes/footer.php'; ?>