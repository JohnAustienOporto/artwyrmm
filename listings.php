<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');
    $stmt = $pdo->query('SELECT l.id, l.title, l.price, l.image_path, l.created_at, u.username FROM listings l JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC');
    $listings = $stmt->fetchAll();
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Server error</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listings - ArtWyrm</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-container">
      <a href="index.html" class="logo"><span class="logo-text">ArtWyrm</span></a>
      <div class="search-bar-container">
        <input type="text" class="search-input" placeholder="Pixel art, 3D assets, Digital Art">
        <button class="search-btn" onclick="window.location.href='search-results.html'">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M9 17A8 8 0 1 0 9 1a8 8 0 0 0 0 16zM19 19l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>
      <div class="nav-buttons"></div>
    </div>
  </nav>

  <main class="search-content">
    <h1 class="search-title">Commission Listings</h1>
    <div class="search-grid">
      <?php foreach ($listings as $l): ?>
        <a href="listing.php?id=<?php echo (int)$l['id']; ?>" class="artist-card">
          <div class="artist-banner" style="background-image:url('<?php echo htmlspecialchars($l['image_path'] ?: 'public/images/placeholder.svg'); ?>'); background-size:cover; background-position:center;"></div>
          <div class="artist-info">
            <div class="artist-avatar"></div>
            <div class="artist-rating"><span class="rating-number">$<?php echo number_format((float)$l['price'], 2); ?></span></div>
            <h3 class="artist-name"><?php echo htmlspecialchars($l['title']); ?></h3>
            <p class="artist-headline">by <?php echo htmlspecialchars($l['username']); ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </main>

  <?php include __DIR__ . '/footer.partial.php'; ?>
  <script src="script.js"></script>
</body>
</html>
