<?php
require_once __DIR__ . '/auth_required.php';
require_once __DIR__ . '/config.php';

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');
    $stmt = $pdo->prepare('SELECT r.id, r.status, r.created_at, l.title, l.price FROM commission_requests r JOIN listings l ON l.id = r.listing_id WHERE r.buyer_id = ? ORDER BY r.created_at DESC');
    $stmt->execute([$_SESSION['user_id']]);
    $rows = $stmt->fetchAll();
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
  <title>My Requests - ArtWyrm</title>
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

  <div class="page-container">
    <div class="page-content">
      <h1 class="page-title">My Commission Requests</h1>
      <section class="content-section">
        <?php if (!$rows): ?>
          <p>No requests yet.</p>
        <?php else: ?>
          <ul class="legal-list">
            <?php foreach ($rows as $r): ?>
              <li>
                <strong><?php echo htmlspecialchars($r['title']); ?></strong>
                — $<?php echo number_format((float)$r['price'], 2); ?>
                — <em><?php echo htmlspecialchars($r['status']); ?></em>
                — <small><?php echo htmlspecialchars($r['created_at']); ?></small>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    </div>
  </div>

  <?php include __DIR__ . '/footer.partial.php'; ?>
  <script src="script.js"></script>
</body>
</html>
