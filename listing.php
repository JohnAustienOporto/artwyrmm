<?php
require_once __DIR__ . '/config.php';
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { http_response_code(404); echo 'Listing not found'; exit; }

$errors = [];
$flash = null;

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');
    $stmt = $pdo->prepare('SELECT l.*, u.username FROM listings l JOIN users u ON u.id = l.user_id WHERE l.id = ?');
    $stmt->execute([$id]);
    $listing = $stmt->fetch();
    if (!$listing) { http_response_code(404); echo 'Listing not found'; exit; }

    // Handle commission request submit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.html');
            exit;
        }
        if ((int)$_SESSION['user_id'] === (int)$listing['user_id']) {
            $errors[] = 'You cannot request your own listing.';
        }
        $requirements = trim($_POST['requirements'] ?? '');
        if ($requirements === '') $errors[] = 'Please describe your commission requirements.';

        if (!$errors) {
            $ins = $pdo->prepare('INSERT INTO commission_requests (listing_id, buyer_id, requirements) VALUES (?,?,?)');
            $ins->execute([$listing['id'], $_SESSION['user_id'], $requirements]);
            $flash = 'Your request has been sent to the artist!';
        }
    }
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
  <title><?php echo htmlspecialchars($listing['title']); ?> - ArtWyrm</title>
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
      <h1 class="page-title"><?php echo htmlspecialchars($listing['title']); ?></h1>
      <section class="content-section">
        <div class="feature-container">
          <div class="feature-image">
            <?php if ($listing['image_path']): ?>
              <img src="<?php echo htmlspecialchars($listing['image_path']); ?>" alt="Listing Image" style="max-width:100%; border-radius:12px;">
            <?php else: ?>
              <div class="placeholder-image"></div>
            <?php endif; ?>
          </div>
          <div class="feature-text">
            <h2>$<?php echo number_format((float)$listing['price'], 2); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($listing['description'])); ?></p>
            <p>by <strong><?php echo htmlspecialchars($listing['username']); ?></strong></p>
            <?php if ($flash): ?><div class="alert-success"><?php echo htmlspecialchars($flash); ?></div><?php endif; ?>
            <?php if ($errors): ?><div class="alert-error"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div><?php endif; ?>

            <?php if (!isset($_SESSION['user_id'])): ?>
              <p><a class="btn-auth" href="login.html">Log in</a> or <a class="btn-auth" href="join.html">Sign up</a> to request a commission.</p>
            <?php elseif ((int)$_SESSION['user_id'] === (int)$listing['user_id']): ?>
              <a class="btn-auth" href="manage_requests.php">Manage Requests</a>
            <?php else: ?>
              <form class="contact-form" action="listing.php?id=<?php echo (int)$listing['id']; ?>" method="POST">
                <div class="form-group">
                  <label for="requirements">Tell the artist what you need</label>
                  <textarea id="requirements" name="requirements" rows="6" required placeholder="Describe style, references, deadlines, etc."></textarea>
                </div>
                <button type="submit" class="btn-submit">Send Request</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </section>
    </div>
  </div>

  <?php include __DIR__ . '/footer.partial.php'; ?>
  <script src="script.js"></script>
</body>
</html>
