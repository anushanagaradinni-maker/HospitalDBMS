<?php

require_once "../config/database.php";

$username = "admin";
$password = "Admin@123";
$admin_name = "Hospital Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO ADMIN (username, password, admin_name)
        VALUES (?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $username,
    $hash,
    $admin_name
]);

echo "Administrator account created successfully.";

?>