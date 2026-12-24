<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$p_id = $_GET["id"];

/* Get existing patient */
$sql = "SELECT * FROM PATIENT WHERE p_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient not found.");
}

/* Update patient */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $p_fn = $_POST["p_fn"];
    $p_ln = $_POST["p_ln"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $street = $_POST["street"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $pincode = $_POST["pincode"];

    $sql = "UPDATE PATIENT SET
                p_fn = ?,
                p_ln = ?,
                gender = ?,
                dob = ?,
                street = ?,
                city = ?,
                state = ?,
                pincode = ?
            WHERE p_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $p_fn,
        $p_ln,
        $gender,
        $dob,
        $street,
        $city,
        $state,
        $pincode,
        $p_id
    ]);

    header("Location: index.php");
    exit;
}

require_once "../includes/header.php";
?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Edit Patient
</h1>

<div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">

<form method="POST">

    <div class="mb-4">
        <label class="block font-semibold mb-2">Patient ID</label>

        <input
            type="text"
            value="<?php echo htmlspecialchars($patient['p_id']); ?>"
            disabled
            class="w-full border rounded-lg px-4 py-2 bg-gray-100"
        >
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">First Name</label>

        <input
            type="text"
            name="p_fn"
            value="<?php echo htmlspecialchars($patient['p_fn']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">Last Name</label>

        <input
            type="text"
            name="p_ln"
            value="<?php echo htmlspecialchars($patient['p_ln']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">Gender</label>

        <select
            name="gender"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
            <option value="Male" <?php if ($patient['gender'] == 'Male') echo 'selected'; ?>>
                Male
            </option>

            <option value="Female" <?php if ($patient['gender'] == 'Female') echo 'selected'; ?>>
                Female
            </option>

            <option value="Other" <?php if ($patient['gender'] == 'Other') echo 'selected'; ?>>
                Other
            </option>
        </select>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">Date of Birth</label>

        <input
            type="date"
            name="dob"
            value="<?php echo htmlspecialchars($patient['dob']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">Street</label>

        <input
            type="text"
            name="street"
            value="<?php echo htmlspecialchars($patient['street']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">City</label>

        <input
            type="text"
            name="city"
            value="<?php echo htmlspecialchars($patient['city']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-2">State</label>

        <input
            type="text"
            name="state"
            value="<?php echo htmlspecialchars($patient['state']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <div class="mb-6">
        <label class="block font-semibold mb-2">Pincode</label>

        <input
            type="text"
            name="pincode"
            value="<?php echo htmlspecialchars($patient['pincode']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >
    </div>

    <button
        type="submit"
        class="bg-blue-700 text-white px-6 py-3 rounded-lg hover:bg-blue-800"
    >
        Update Patient
    </button>

    <a
        href="index.php"
        class="ml-3 bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600"
    >
        Cancel
    </a>

</form>

</div>

<?php
require_once "../includes/footer.php";
?>