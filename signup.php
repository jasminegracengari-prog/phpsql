<?php
require_once 'db.php';
$pageTitle = "Sign Up - The Moonlit Library";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? '';
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!empty($fullName) && !empty($username) && $age > 0 && !empty($gender) && $email && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, username, age, gender, email, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$fullName, $username, $age, $gender, $email, $hashedPassword]);

            header("Location: login.php?registered=success");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry error code
                $error = "Username or Email is already registered!";
            } else {
                $error = "An error occurred: " . $e->getMessage();
            }
        }
    } else {
        $error = "Please fill out all fields correctly.";
    }
}

include 'header.php';
?>

<h1>Sign Up for The Moonlit Library</h1>

<?php if (!empty($error)): ?>
    <p style="color: #ff4d4d; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<div class="split-screen-container">
    <div class="split-image-side">
        <img src="Html images/img_21.jpeg" alt="Library Illustration">
    </div>
    
    <form action="signup.php" method="POST">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" required>

        <label>Gender:</label>
        <div class="radio-group">
            <input type="radio" id="male" name="gender" value="male" required>
            <label for="male">Male</label>
            
            <input type="radio" id="female" name="gender" value="female" required>
            <label for="female">Female</label>
        </div>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Sign Up</button>
    </form>
</div>

<div class="social-login-container">
    <p>Or register with</p>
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