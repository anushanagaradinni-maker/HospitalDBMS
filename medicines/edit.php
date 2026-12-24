<?php
require_once "../admin/auth.php";
require_once "../config/database.php";

if (!isset($_GET["t_id"]) || !isset($_GET["medicine"])) {
    header("Location: index.php");
    exit;
}

$t_id = $_GET["t_id"];
$medicine_name = $_GET["medicine"];


/* Update medicine */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_medicine_name = $_POST["medicine_name"];
    $quantity = $_POST["quantity"];
    $duration = $_POST["duration"];

    $sql = "UPDATE TREATMENT_MEDICINE
            SET medicine_name = ?, quantity = ?, duration = ?
            WHERE t_id = ? AND medicine_name = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $new_medicine_name,
        $quantity,
        $duration,
        $t_id,
        $medicine_name
    ]);

    header("Location: index.php");
    exit;
}


/* Get current medicine */

$sql = "SELECT *
        FROM TREATMENT_MEDICINE
        WHERE t_id = ? AND medicine_name = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $t_id,
    $medicine_name
]);

$medicine = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medicine) {
    die("Medicine not found.");
}


require_once "../includes/header.php";

?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Edit Patient Medicine
</h1>

<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">

<form method="POST">


    <!-- Treatment ID -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Treatment ID
        </label>

        <input
            type="text"
            value="<?php echo htmlspecialchars($medicine['t_id']); ?>"
            disabled
            class="w-full border rounded-lg px-4 py-2 bg-gray-100"
        >

    </div>


    <!-- Medicine Name -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Medicine Name
        </label>

        <input
            type="text"
            name="medicine_name"
            value="<?php echo htmlspecialchars($medicine['medicine_name']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Quantity -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Quantity
        </label>

        <input
            type="number"
            name="quantity"
            value="<?php echo htmlspecialchars($medicine['quantity']); ?>"
            min="1"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Duration -->

    <div class="mb-6">

        <label class="block font-semibold mb-2">
            Duration
        </label>

        <input
            type="text"
            name="duration"
            value="<?php echo htmlspecialchars($medicine['duration']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Buttons -->

    <div class="flex gap-3">

        <button
            type="submit"
            class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800"
        >
            Update Medicine
        </button>

        <a
            href="index.php"
            class="bg-gray-500 text-white px-5 py-3 rounded-lg hover:bg-gray-600"
        >
            Cancel
        </a>

    </div>

</form>

</div>


<?php
require_once "../includes/footer.php";
?>