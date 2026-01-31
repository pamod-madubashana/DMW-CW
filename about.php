<?php
/**
 * About Page
 * Information about the library and how reservation works
 */
$page_title = "About";
require_once 'includes/header.php';
?>

<h1>About BookHaven Library</h1>

<div class="content-section">
    <h2>Our Story</h2>
    <p>Founded in 2023, BookHaven Library has been serving the community with a passion for knowledge and literacy. Our mission is to provide access to information, promote reading, and create a welcoming space for learning and discovery.</p>
    
    <p>We house over 10,000 books across various genres including fiction, non-fiction, science, history, and children's literature. Our dedicated staff is committed to helping you find the perfect book for your interests.</p>
</div>

<div class="content-section">
    <h2>How Reservation Works</h2>
    <p>Our reservation system ensures fair access to popular titles. Here's how it works:</p>
    
    <ol>
        <li><strong>Search:</strong> Find the book you want using our catalog</li>
        <li><strong>Check Availability:</strong> See if copies are available</li>
        <li><strong>Reserve:</strong> Log in and reserve your copy</li>
        <li><strong>Notification:</strong> We'll notify you when the book is ready</li>
        <li><strong>Pick Up:</strong> Collect your book within 48 hours</li>
    </ol>
    
    <p>Each user can have up to 3 active reservations at a time. You can cancel reservations at any time through your account.</p>
</div>

<div class="content-section">
    <h2>Library Rules</h2>
    <ul>
        <li>Maintain silence in designated quiet zones</li>
        <li>Handle books with care</li>
        <li>Return borrowed books on time to avoid late fees</li>
        <li>No food or drinks near books</li>
        <li>Respect fellow library users</li>
        <li>Follow reservation rules and guidelines</li>
    </ul>
</div>

<div class="content-section">
    <h2>Opening Hours</h2>
    <table>
        <tr>
            <th>Day</th>
            <th>Hours</th>
        </tr>
        <tr>
            <td>Monday - Friday</td>
            <td>9:00 AM - 8:00 PM</td>
        </tr>
        <tr>
            <td>Saturday</td>
            <td>10:00 AM - 6:00 PM</td>
        </tr>
        <tr>
            <td>Sunday</td>
            <td>12:00 PM - 5:00 PM</td>
        </tr>
    </table>
</div>

<div class="content-section">
    <h2>Contact Information</h2>
    <p><strong>Address:</strong> 123 Library Street, Knowledge City, KC 12345</p>
    <p><strong>Phone:</strong> (123) 456-7890</p>
    <p><strong>Email:</strong> info@bookhaven-library.com</p>
    <p><strong>Website:</strong> www.bookhaven-library.com</p>
</div>

<?php require_once 'includes/footer.php'; ?>