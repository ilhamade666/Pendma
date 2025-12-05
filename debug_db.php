<?php
$output = "=== DATABASE DEBUG ===\n";
$output .= "Time: " . date('Y-m-d H:i:s') . "\n\n";

// Test basic PHP
$output .= "✓ PHP Script executed\n\n";

// Try connection with PDO
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=laravel', 'root', '');
    $output .= "✓ PDO Connection successful\n";
    
    // Get all tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $output .= "Tables found: " . count($tables) . "\n";
    $output .= "Tables: " . implode(', ', $tables) . "\n\n";
    
    // Check admins table
    if (in_array('admins', $tables)) {
        $output .= "✓ admins table exists\n";
        $count = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        $output .= "  Rows: $count\n";
    } else {
        $output .= "✗ admins table NOT found\n";
    }
    
    // Check pengumuman table
    if (in_array('pengumuman', $tables)) {
        $output .= "✓ pengumuman table exists\n";
        $count = $pdo->query("SELECT COUNT(*) FROM pengumuman")->fetchColumn();
        $output .= "  Rows: $count\n";
    } else {
        $output .= "✗ pengumuman table NOT found\n";
    }
    
} catch (PDOException $e) {
    $output .= "✗ Database Error: " . $e->getMessage() . "\n";
}

// Write to file
file_put_contents('debug_output.txt', $output);

// Also try to display
echo $output;
?>
