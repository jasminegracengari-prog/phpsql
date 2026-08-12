<?php
require_once 'db.php';
$pageTitle = "The Moonlit Library";
include 'header.php';

// Fetch trending books dynamically from MySQL database
$stmt = $pdo->prepare("SELECT * FROM books WHERE is_trending = 1");
$stmt->execute();
$trendingBooks = $stmt->fetchAll();
?>

<div class="hero-container">
    <div class="hero-text-content">
        <h1>Welcome <?php echo isset($_SESSION['username']) ? ', ' . htmlspecialchars($_SESSION['username']) : ''; ?> to The Moonlit Library</h1>
        <h2>Where stories glow after dark</h2>
        <p>Discover your next favorite read, no matter the time of day.</p>
    </div>
    
    <div class="hero-buttons">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="browse.php"><button>Explore Books</button></a>
        <?php else: ?>
            <a href="login.php"><button>Login</button></a>
            <a href="signup.php"><button>Sign up</button></a>
        <?php endif; ?>
    </div>
</div>

<hr>

<h3>Read, react, and connect with millions of fans who live for the same stories you do.</h3>

<input type="text" placeholder="Search for books..." class="search-bar">
<p>Find your next read</p>

<h2>Trending Now</h2>
<div class="trending-books">
    <?php foreach ($trendingBooks as $index => $book): ?>
        <div class="book-card-<?php echo ($index % 3) + 1; ?>">
            <img src="<?php echo htmlspecialchars($book['image_path']); ?>" alt="Book" width="100">
            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
            <p><?php echo htmlspecialchars($book['genre']); ?></p>
            <button>Read Now</button>
        </div>
    <?php endforeach; ?>
</div>

<hr>

<?php include 'footer.php'; ?>