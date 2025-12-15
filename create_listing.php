<?php
require_once __DIR__ . '/auth_required.php';
require_once __DIR__ . '/config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($title === '' || strlen($title) > 150) $errors[] = 'Title is required (max 150).';
    if ($description === '') $errors[] = 'Description is required.';
    if (!is_numeric($price) || (float)$price <= 0) $errors[] = 'Enter a valid price.';

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $tmp = $_FILES['image']['tmp_name'];
        if (!is_uploaded_file($tmp)) {
            $errors[] = 'Invalid upload.';
        } else {
            $type = mime_content_type($tmp);
            if (!isset($allowed[$type])) {
                $errors[] = 'Image must be JPG, PNG, or WEBP.';
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $errors[] = 'Image must be under 5MB.';
            }
        }
    }

    if (!$errors) {
        try {
            $pdo = get_pdo();
            $pdo->exec('USE `' . DB_NAME . '`');
            $stmt = $pdo->prepare('INSERT INTO listings (user_id, title, description, price, image_path) VALUES (?,?,?,?,?)');
            $stmt->execute([$_SESSION['user_id'], $title, $description, number_format((float)$price, 2, '.', ''), null]);
            $listingId = (int)$pdo->lastInsertId();

            // Handle image upload after ID is known
            if (!empty($_FILES['image']['name']) && !$errors) {
                $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $type = mime_content_type($_FILES['image']['tmp_name']);
                $ext = $extMap[$type] ?? 'jpg';
                $uploadDir = __DIR__ . '/public/images/uploads';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0775, true);
                }
                $filename = 'listing_' . $listingId . '_' . time() . '.' . $ext;
                $dest = $uploadDir . '/' . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $relPath = 'public/images/uploads/' . $filename;
                    $u = $pdo->prepare('UPDATE listings SET image_path = ? WHERE id = ?');
                    $u->execute([$relPath, $listingId]);
                }
            }

            header('Location: listing.php?id=' . $listingId);
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Server error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Listing - ArtWyrm</title>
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
      <h1 class="page-title">Create a Listing</h1>
      <?php if ($errors): ?>
        <div class="alert-error"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
      <?php endif; ?>
      <form class="contact-form" action="create_listing.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label for="title">Title</label>
          <input type="text" id="title" name="title" required maxlength="150">
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="8" required></textarea>
        </div>
        <div class="form-group">
          <label for="price">Price (USD)</label>
          <input type="number" id="price" name="price" min="1" step="0.01" required>
        </div>
        <div class="form-group">
          <label for="image">Image (optional)</label>
          <input type="file" id="image" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn-submit">Publish Listing</button>
      </form>
    </div>
  </div>

  <?php include __DIR__ . '/footer.partial.php'; ?>
  <script src="script.js"></script>
</body>
</html>
