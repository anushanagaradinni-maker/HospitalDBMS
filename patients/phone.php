<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$p_id = $_GET["id"] ?? null;

if (!$p_id) {
    header("Location: index.php");
    exit;
}


/* Get patient */
$sql = "SELECT p_fn, p_ln
        FROM PATIENT
        WHERE p_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient not found.");
}


/* Add phone number */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $phone = trim($_POST["phone"] ?? "");

    if ($phone !== "") {

        try {

            $sql = "INSERT INTO P_PHONENO (p_id, p_phoneno)
                    VALUES (?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $p_id,
                $phone
            ]);

        } catch (PDOException $e) {

            // Ignore duplicate phone number
        }
    }

    header("Location: phone.php?id=" . $p_id);
    exit;
}


/* Delete phone number */
if (isset($_GET["delete"])) {

    $phoneToDelete = $_GET["delete"];

    try {

        $sql = "DELETE FROM P_PHONENO
                WHERE p_id = ?
                AND p_phoneno = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $p_id,
            $phoneToDelete
        ]);

    } catch (PDOException $e) {

        // Do nothing
    }

    header("Location: phone.php?id=" . $p_id);
    exit;
}


/* Get existing phone numbers */
$sql = "SELECT p_phoneno
        FROM P_PHONENO
        WHERE p_id = ?
        ORDER BY p_phoneno";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$phones = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold text-blue-700 mb-2">
        Patient Phone Numbers
    </h1>

    <p class="text-gray-600 mb-6">
        Patient:
        <strong>
            <?php
            echo htmlspecialchars(
                $patient["p_fn"] . " " . $patient["p_ln"]
            );
            ?>
        </strong>
    </p>


    <div class="bg-white rounded-xl shadow-md p-6">


        <!-- Add Phone -->
        <h2 class="text-xl font-semibold mb-4">
            Add Phone Number
        </h2>

        <form method="POST" class="flex gap-3">

            <input
                type="text"
                name="phone"
                placeholder="Enter phone number"
                required
                class="flex-1 border border-gray-300 rounded-lg
                       px-4 py-2 focus:outline-none
                       focus:ring-2 focus:ring-blue-500"
            >

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2
                       rounded-lg hover:bg-blue-700
                       transition font-semibold"
            >
                Add
            </button>

        </form>


        <!-- Existing Phone Numbers -->
        <h2 class="text-xl font-semibold mt-8 mb-4">
            Existing Phone Numbers
        </h2>


        <?php if (count($phones) > 0): ?>

            <div class="space-y-3">

                <?php foreach ($phones as $phone): ?>

                    <div class="flex items-center justify-between
                                border border-gray-200 rounded-lg
                                px-4 py-3">

                        <span class="text-gray-700 font-medium">

                            <?php
                            echo htmlspecialchars(
                                $phone["p_phoneno"]
                            );
                            ?>

                        </span>


                        <a
                            href="phone.php?id=<?php echo urlencode($p_id); ?>&delete=<?php echo urlencode($phone["p_phoneno"]); ?>"
                            onclick="return confirm('Are you sure you want to delete this phone number?');"
                            class="bg-red-600 text-white px-4 py-2
                                   rounded-lg hover:bg-red-700
                                   transition font-semibold"
                        >
                            Delete
                        </a>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="text-gray-500">
                No phone numbers added.
            </p>

        <?php endif; ?>


        <!-- Back -->
        <div class="mt-6">

            <a
                href="index.php"
                class="inline-block bg-gray-200 text-gray-700
                       px-5 py-2 rounded-lg
                       hover:bg-gray-300 transition font-semibold"
            >
                ← Back to Patients
            </a>

        </div>

    </div>

</div>


<?php
require_once "../includes/footer.php";
?>