<?php
require_once "../admin/auth.php";
require_once "../config/database.php";

if (isset($_GET["id"])) {

    $b_id = $_GET["id"];

    $sql = "DELETE FROM BILL
            WHERE b_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$b_id]);
}

header("Location: index.php");
exit;

?>