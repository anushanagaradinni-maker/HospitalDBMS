<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if (isset($_GET["id"])) {

    $p_id = $_GET["id"];

    $sql = "DELETE FROM PATIENT WHERE p_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$p_id]);
}

header("Location: index.php");
exit;

?>