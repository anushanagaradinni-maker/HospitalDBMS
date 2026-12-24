<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if (isset($_GET["id"])) {

    $a_id = $_GET["id"];

    $sql = "DELETE FROM APPOINTMENT
            WHERE a_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$a_id]);
}

header("Location: index.php");
exit;

?>