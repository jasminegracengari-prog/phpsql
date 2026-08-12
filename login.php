<?php
require_once 'db.php';
$pageTitle = "Login - The Moonlit Library";

$error = "";
$success = "";

if (isset($_GET['registered']) && $_GET['registered'] === 'success') {
    $success = "Registration successful! Please log in below.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Please enter both username and password.";
    }
}

include 'header.php';
?>

<div class="split-screen-container">
    <div class="split-image-side">
        <img src="Html images/img_21.jpeg" alt="Library Illustration">
    </div>

    <form action="login.php" method="POST">
        <h1>Login to The Moonlit Library</h1>

        <?php if (!empty($success)): ?>
            <p style="color: #28a745; font-weight: bold;"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p style="color: #ff4d4d; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit">Login</button>
        <a href="signup.php" style="display:block; margin-top: 1rem;">Don't have an account? Sign up</a>
    </form>
</div>

<div class="social-login-container">
    <p>Or log in with</p>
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