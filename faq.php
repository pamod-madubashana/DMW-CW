<?php
/**
 * FAQ Page
 * Frequently asked questions about the library
 */
$page_title = "FAQ";
require_once 'includes/header.php';
?>

<h1>Frequently Asked Questions</h1>

<div class="content-section">
    <h2>General Questions</h2>
    
    <div class="faq-item">
        <h3>How do I become a member?</h3>
        <p>Membership is free for all residents. Simply visit our library with a valid ID and fill out the membership form. You can also register online through our website.</p>
    </div>
    
    <div class="faq-item">
        <h3>How many books can I borrow at once?</h3>
        <p>Members can borrow up to 5 books at a time. This limit applies to physical books. Digital resources have separate limits.</p>
    </div>
    
    <div class="faq-item">
        <h3>How long can I keep borrowed books?</h3>
        <p>Borrowed books can be kept for 3 weeks. You can renew them up to 2 times if no one else has placed a hold on the book.</p>
    </div>
    
    <h2>Reservation Questions</h2>
    
    <div class="faq-item">
        <h3>How do I reserve a book?</h3>
        <p>Log in to your account, search for the book you want, and click the "Reserve (Mark as Mine)" button if the book is available. You'll be notified when the book is ready for pickup.</p>
    </div>
    
    <div class="faq-item">
        <h3>How long do I have to pick up a reserved book?</h3>
        <p>You have 48 hours to collect your reserved book after receiving notification. After this period, the reservation will be cancelled and the book will be offered to the next person in the queue.</p>
    </div>
    
    <div class="faq-item">
        <h3>Can I cancel a reservation?</h3>
        <p>Yes, you can cancel your reservation at any time before picking up the book. Visit the "My Reservations" page in your account and click the "Cancel" button next to the reservation.</p>
    </div>
    
    <h2>Request Questions</h2>
    
    <div class="faq-item">
        <h3>How do I request a book that isn't in your collection?</h3>
        <p>Navigate to the "Request a Book" page in your account, fill out the form with the book details and reason for your request. Our team reviews all requests weekly.</p>
    </div>
    
    <div class="faq-item">
        <h3>How long does it take for a book request to be processed?</h3>
        <p>Book requests are reviewed weekly. Popular titles or educational materials are given priority. You'll receive an email notification about the status of your request.</p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>