<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

$rating = $_POST["rating"] ?? "";

if (!in_array($rating, ["1", "2", "3", "4", "5"])) {
    header("Location: ../index.php");
    exit;
}

try {

    $sql = "INSERT INTO RATING (rating, rating_date)
            VALUES (?, CURDATE())";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$rating]);

    header("Location: ../index.php?rating=success");
    exit;

} catch (PDOException $e) {

    header("Location: ../index.php?rating=error");
    exit;
}

?>