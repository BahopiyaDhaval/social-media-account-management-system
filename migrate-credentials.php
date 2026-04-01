<?php
include 'includes/db.php';
include 'includes/functions.php';

redirectIfNotLoggedIn();

try {
    $pdo->exec("ALTER TABLE social_accounts ADD COLUMN platform_password VARCHAR(255) AFTER platform_username;");
    echo "<h1>Database Migration Successful!</h1>";
    echo "<p>The 'platform_password' column has been added to the 'social_accounts' table.</p>";
    echo "<a href='manage-accounts.php'>Go back to Manage Accounts</a>";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "<h1>Migration already completed!</h1>";
        echo "<p>The column 'platform_password' already exists.</p>";
        echo "<a href='manage-accounts.php'>Go back to Manage Accounts</a>";
    } else {
        echo "<h1>Migration Failed</h1>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>
