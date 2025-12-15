<?php
require_once __DIR__ . '/auth_required.php';
require_once __DIR__ . '/config.php';

$flash = null;
$errors = [];

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $reqId = (int)($_POST['request_id'] ?? 0);
        $newStatus = $_POST['status'] ?? 'pending';
        if (!in_array($newStatus, ['pending','accepted','declined','completed'], true)) {
            $errors[] = 'Invalid status value.';
        }
        if (!$errors && $reqId > 0) {
            // Ensure the current user owns the listing for this request
            $check = $pdo->prepare('SELECT r.id FROM commission_requests r JOIN listings l ON l.id = r.listing_id WHERE r.id = ? AND l.user_id = ?');
            $check->execute([$reqId, $_SESSION['user_id']]);
            if (!$check->fetch()) {
                $errors[] = 'You are not allowed to modify this request.';
            } else {
                $upd = $pdo->prepare('UPDATE commission_requests SET status = ? WHERE id = ?');
                $upd->execute([$newStatus, $reqId]);
                $flash = 'Request updated.';
            }
        }
    }

    // Load incoming requests for listings owned by the current user
    $stmt = $pdo->prepare('SELECT r.id, r.status, r.created_at, r.requirements, l.title, u.username as buyer FROM commission_requests r JOIN listings l ON l.id = r.listing_id JOIN users u ON u.id = r.buyer_id WHERE l.user_id = ? ORDER BY r.created_at DESC');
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
  <title>Manage Requests - ArtWyrm</title>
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
      <h1 class="page-title">Incoming Commission Requests</h1>
      <?php if ($flash): ?><div class="alert-success"><?php echo htmlspecialchars($flash); ?></div><?php endif; ?>
      <?php if ($errors): ?><div class="alert-error"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div><?php endif; ?>

      <section class="content-section">
        <?php if (!$rows): ?>
          <p>No incoming requests yet.</p>
        <?php else: ?>
          <ul class="legal-list">
            <?php foreach ($rows as $r): ?>
              <li>
                <strong><?php echo htmlspecialchars($r['title']); ?></strong>
                — from @<?php echo htmlspecialchars($r['buyer']); ?>
                — <em><?php echo htmlspecialchars($r['status']); ?></em>
                <div style="margin-top:8px;">
                  <details>
                    <summary>View requirements</summary>
                    <div><?php echo nl2br(htmlspecialchars($r['requirements'])); ?></div>
                  </details>
                </div>
                <form action="manage_requests.php" method="POST" style="margin-top:8px;">
                  <input type="hidden" name="request_id" value="<?php echo (int)$r['id']; ?>">
                  <select name="status" class="form-group">
                    <?php foreach (['pending','accepted','declined','completed'] as $opt): ?>
                      <option value="<?php echo $opt; ?>" <?php echo $opt===$r['status']?'selected':''; ?>><?php echo ucfirst($opt); ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn-submit" type="submit">Update</button>
                </form>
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
