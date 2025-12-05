<?php
require_once __DIR__ . "/src/bootstrap.php";


//$files = glob(__DIR__ . "/migrations/01_create_users_table.php");
//$files = glob(__DIR__ . "/migrations/02_create_tickets_table.php");
$files = glob(__DIR__ . "/migrations/03_insert_admin.php");

foreach ($files as $file) {
    echo "Running migration: $file\n";
    require $file;
}

echo "Migrations completed successfully.\n";
?>