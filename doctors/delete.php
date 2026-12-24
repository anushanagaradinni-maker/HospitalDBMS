<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

$dr_id = $_GET["id"] ?? "";

if ($dr_id === "") {
    header("Location: index.php");
    exit;
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM DOCTOR
        WHERE dr_id = ?
    ");

    $stmt->execute([$dr_id]);

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    die(
        "Doctor cannot be deleted because this doctor is being used by other records."
    );

}

?>