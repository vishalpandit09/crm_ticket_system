<?php

$adminEmail = "admin@gmail.com";
$adminPass = password_hash("admin123", PASSWORD_DEFAULT);


$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email=?");
$stmt->execute([$adminEmail]);
$count = $stmt->fetchColumn();

if ($count == 0) {
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role)
        VALUES (:name, :email, :password, :role)
    ");

    $stmt->execute([
        ':name' => 'Admin',
        ':email' => $adminEmail,
        ':password' => $adminPass,
        ':role' => 'admin'
    ]);

    echo "Admin user created successfully.";
} else {
    echo "Admin user already exists.";
}
?>