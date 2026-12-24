<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

$dept_id = $_GET["id"] ?? "";

if ($dept_id === "") {
    header("Location: index.php");
    exit;
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM DEPARTMENT
        WHERE dept_id = ?
    ");

    $stmt->execute([$dept_id]);

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    die(
        "Department cannot be deleted because it is being used by other records."
    );
}

?>