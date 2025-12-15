<?php
require_once __DIR__ . '/auth_required.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - ArtWyrm</title>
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
      <h1 class="page-title">Dashboard</h1>
      <section class="content-section">
        <div class="dashboard-links">
          <a class="btn-auth" href="create_listing.php">Create Listing</a>
          <a class="btn-auth" href="listings.php">Browse Listings</a>
          <a class="btn-auth" href="my_requests.php">My Requests</a>
          <a class="btn-auth" href="manage_requests.php">Manage Requests</a>
        </div>
      </section>
    </div>
  </div>

  <?php include __DIR__ . '/footer.partial.php'; ?>
  <script src="script.js"></script>
</body>
</html>
