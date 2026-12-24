<?php
require_once "../admin/auth.php";
require_once "../config/database.php";

if (isset($_GET["id"])) {

    $t_id = $_GET["id"];

    $sql = "DELETE FROM TREATMENT
            WHERE t_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$t_id]);
}

header("Location: index.php");
exit;

?>