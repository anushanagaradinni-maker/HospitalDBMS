<?php
require_once "../admin/auth.php";
require_once "../config/database.php";

if (isset($_GET["t_id"]) && isset($_GET["medicine"])) {

    $t_id = $_GET["t_id"];
    $medicine_name = $_GET["medicine"];

    $sql = "DELETE FROM TREATMENT_MEDICINE
            WHERE t_id = ? AND medicine_name = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $t_id,
        $medicine_name
    ]);
}

header("Location: index.php");
exit;

?>