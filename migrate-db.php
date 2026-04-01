<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

if ($_SESSION['role'] !== 'superadmin' && $_SESSION['role'] !== 'admin') {
    die("Only admins can run migrations.");
}

try {
    $pdo->exec("ALTER TABLE social_accounts ADD COLUMN account_link VARCHAR(255) AFTER refresh_token;");
    echo "<h1>Database Migration Successful!</h1>";
    echo "<p>The 'account_link' column has been added to the 'social_accounts' table.</p>";
    echo "<a href='manage-accounts.php'>Go back to Manage Accounts</a>";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "<h1>Migration already completed!</h1>";
        echo "<p>The column 'account_link' already exists.</p>";
        echo "<a href='manage-accounts.php'>Go back to Manage Accounts</a>";
    } else {
        echo "<h1>Migration Failed</h1>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>
