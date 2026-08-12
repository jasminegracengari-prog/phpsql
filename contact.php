<?php
require_once 'db.php';
$pageTitle = "Contact Us - The Moonlit Library";

$messageStatus = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $email, $message])) {
            $messageStatus = "<p style='color: #28a745; font-weight: bold;'>Thank you! Your message has been saved.</p>";
        } else {
            $messageStatus = "<p style='color: #ff4d4d; font-weight: bold;'>Failed to save your message. Please try again.</p>";
        }
    } else {
        $messageStatus = "<p style='color: #ff4d4d; font-weight: bold;'>Please fill in all fields.</p>";
    }
}

include 'header.php';
?>

<h1>Contact Us at The Moonlit Library</h1>
<p>We'd love to hear from you!<br> Reach out to us with any questions or feedback.</p>

<?php echo $messageStatus; ?>

<form id="contact-form" action="contact.php" method="POST">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>
    
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    
    <label for="message">Message:</label>
    <textarea id="message" name="message" required></textarea>
    
    <button type="submit">Send</button>
</form>

<h2>Get in Touch</h2>
<p>
    <b>Email:</b> contact@moonlitlibrary.com<br>
    <b>Phone:</b> (123) 456-7890<br>
    <b>Address:</b> 123 Moonlit Lane, Booktown, USA
</p>

<div class="social-login-container">
    <p>Connect with us on social media</p>
    <div class="social-buttons">
        <a href="https://google.com" target="_blank" class="btn-social btn-google" aria-label="Google">
            <i class="fab fa-google"></i>
        </a>
        <a href="https://facebook.com" target="_blank" class="btn-social btn-facebook" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://instagram.com" target="_blank" class="btn-social btn-instagram" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>