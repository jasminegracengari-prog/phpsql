<?php
require_once 'db.php';
$pageTitle = "Browse - The Moonlit Library";
include 'header.php';

$selectedGenre = $_GET['genre'] ?? 'All Genres';

if ($selectedGenre !== 'All Genres' && !empty($selectedGenre)) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE genre = ?");
    $stmt->execute([$selectedGenre]);
} else {
    $stmt = $pdo->query("SELECT * FROM books");
}
$books = $stmt->fetchAll();

// Fetch distinct genres for dropdown
$genresStmt = $pdo->query("SELECT DISTINCT genre FROM books");
$genres = $genresStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<h1>Browse. Read. Obsess.</h1>
<p>Explore our collection of books across various genres.</p>

<form method="GET" action="browse.php" style="background:none; border:none; padding:0; max-width:300px; margin: 1rem auto;">
    <select name="genre" onchange="this.form.submit()">
        <option value="All Genres" <?php echo $selectedGenre === 'All Genres' ? 'selected' : ''; ?>>All Genres</option>
        <?php foreach ($genres as $genre): ?>
            <option value="<?php echo htmlspecialchars($genre); ?>" <?php echo $selectedGenre === $genre ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($genre); ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<hr>
<h2>Peek into our most liked books in all genres</h2>
<table style="width:100%">
  <tr>
    <th>Genre</th>
    <th>Top Book</th> 
    <th>Author</th>
  </tr>
  <?php if (count($books) > 0): ?>
      <?php foreach ($books as $book): ?>
      <tr>
        <td><?php echo htmlspecialchars($book['genre']); ?></td>
        <td>
            <a href="<?php echo htmlspecialchars($book['link']); ?>">
                <button><?php echo htmlspecialchars($book['title']); ?></button>
            </a>
        </td> 
        <td><?php echo htmlspecialchars($book['author']); ?></td>
      </tr>
      <?php endforeach; ?>
  <?php else: ?>
      <tr>
        <td colspan="3" style="text-align:center;">No books found for this genre.</td>
      </tr>
  <?php endif; ?>
</table>

<?php include 'footer.php'; ?>