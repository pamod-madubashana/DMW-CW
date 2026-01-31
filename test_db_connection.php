<?php
/**
 * Test script to check database connection
 */
require_once 'includes/db.php';

echo "<h2>Database Connection Test</h2>";

if (isset($pdo)) {
    echo "<p style='color: green;'>✓ Database connection established</p>";
    
    // Test if the users table exists
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✓ Users table exists</p>";
            
            // Check if there are any users
            $userCount = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch();
            echo "<p style='color: blue;'>Found " . $userCount['count'] . " users in the database</p>";
        } else {
            echo "<p style='color: red;'>✗ Users table does not exist. You need to run database.sql to create the tables.</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error checking tables: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
}

echo "<h3>Form Processing Test</h3>";
echo "<p>Request Method: " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p>POST Data: ";
var_dump($_POST);
echo "</p>";

if (isset($_POST['register'])) {
    echo "<p>Register form was submitted!</p>";
} elseif (isset($_POST['login'])) {
    echo "<p>Login form was submitted!</p>";
}
?>
<form method="post">
    <input type="hidden" name="test" value="1">
    <button type="submit">Test Form Submission</button>
</form>