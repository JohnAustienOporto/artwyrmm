<?php
// Run this once in your XAMPP environment to create/upgrade the database and tables.
// Visit via http://localhost/path/to/install_database.php
require_once __DIR__ . '/config.php';

try {
    $pdo = get_pdo();

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    // Create users table (baseline)
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(191) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // Profiles (1:1 with users)
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS profiles (
            user_id INT UNSIGNED PRIMARY KEY,
            display_name VARCHAR(80) NOT NULL,
            bio TEXT NULL,
            country VARCHAR(80) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_profiles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // Listings (commission offerings)
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS listings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            title VARCHAR(150) NOT NULL,
            description TEXT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            image_path VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_listings_user (user_id),
            CONSTRAINT fk_listings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // Commission requests (buyer -> seller listing)
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS commission_requests (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            listing_id INT UNSIGNED NOT NULL,
            buyer_id INT UNSIGNED NOT NULL,
            requirements TEXT NOT NULL,
            status ENUM('pending','accepted','declined','completed') NOT NULL DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_requests_listing (listing_id),
            INDEX idx_requests_buyer (buyer_id),
            CONSTRAINT fk_requests_listing FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
            CONSTRAINT fk_requests_buyer FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // Contact messages (from earlier step)
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS contact_messages (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(191) NOT NULL,
            subject VARCHAR(200) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // Seed demo user if not exists
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute(['admin@example.com']);
    $exists = (int)$stmt->fetchColumn() > 0;
    if (!$exists) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?,?,?)');
        $ins->execute(['admin', 'admin@example.com', $hash]);
        // Create a simple profile for demo user
        $uid = (int)$pdo->lastInsertId();
        $p = $pdo->prepare('INSERT INTO profiles (user_id, display_name, bio, country) VALUES (?,?,?,?)');
        $p->execute([$uid, 'Admin', 'Demo artist profile', 'Philippines']);
        // Seed a demo listing
        $l = $pdo->prepare('INSERT INTO listings (user_id, title, description, price, image_path) VALUES (?,?,?,?,?)');
        $l->execute([$uid, 'Headshot/Profile Pic', 'Clean headshot portrait style illustration. Includes 2 revisions.', 5.00, null]);
    }

    echo '<h1>Database installation/upgrade complete</h1>';
    echo '<p>Database: ' . htmlspecialchars(DB_NAME) . '</p>';
    echo '<ul>';
    echo '<li>Tables ensured: users, profiles, listings, commission_requests, contact_messages</li>';
    echo '<li>Seeded user (if missing): admin@example.com / admin123</li>';
    echo '<li>Seeded sample listing (if user seeded)</li>';
    echo '</ul>';
    echo '<p>You can now use create_listing.php, listings.php, and listing.php.</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Installation failed</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
