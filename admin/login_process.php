<?php

session_start();

require_once "../config/database.php";

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$sql = "SELECT * FROM ADMIN WHERE username = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$username]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin && password_verify($password, $admin["password"])) {

    $_SESSION["admin_id"] = $admin["admin_id"];
    $_SESSION["admin_name"] = $admin["admin_name"];

    header("Location: dashboard.php");
    exit;

} else {

    echo "Invalid username or password.";
}

?>