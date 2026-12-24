<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$a_id = $_GET["id"];


/* Update appointment */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $p_id = $_POST["p_id"];
    $dr_id = $_POST["dr_id"];
    $a_date = $_POST["a_date"];
    $a_time = $_POST["a_time"];

    $sql = "UPDATE APPOINTMENT
            SET p_id = ?, dr_id = ?, a_date = ?, a_time = ?
            WHERE a_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $p_id,
        $dr_id,
        $a_date,
        $a_time,
        $a_id
    ]);

    header("Location: index.php");
    exit;
}


/* Get current appointment */

$sql = "SELECT *
        FROM APPOINTMENT
        WHERE a_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$a_id]);

$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appointment) {
    die("Appointment not found.");
}


/* Get patients */

$patients = $pdo->query(
    "SELECT p_id, p_fn, p_ln
     FROM PATIENT
     ORDER BY p_id"
)->fetchAll(PDO::FETCH_ASSOC);


/* Get doctors */

$doctors = $pdo->query(
    "SELECT dr_id, dr_fn, dr_ln
     FROM DOCTOR
     ORDER BY dr_id"
)->fetchAll(PDO::FETCH_ASSOC);


require_once "../includes/header.php";

?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Edit Appointment
</h1>

<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">

<form method="POST">

    <!-- Appointment ID -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Appointment ID
        </label>

        <input
            type="text"
            value="<?php echo htmlspecialchars($appointment['a_id']); ?>"
            disabled
            class="w-full border rounded-lg px-4 py-2 bg-gray-100"
        >

    </div>


    <!-- Patient -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Patient
        </label>

        <select
            name="p_id"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <?php foreach ($patients as $patient) { ?>

                <option
                    value="<?php echo htmlspecialchars($patient['p_id']); ?>"
                    <?php
                    if ($patient['p_id'] == $appointment['p_id']) {
                        echo "selected";
                    }
                    ?>
                >

                    <?php
                    echo htmlspecialchars(
                        $patient['p_id'] . " - " .
                        $patient['p_fn'] . " " .
                        $patient['p_ln']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>

    </div>


    <!-- Doctor -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Doctor
        </label>

        <select
            name="dr_id"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <?php foreach ($doctors as $doctor) { ?>

                <option
                    value="<?php echo htmlspecialchars($doctor['dr_id']); ?>"
                    <?php
                    if ($doctor['dr_id'] == $appointment['dr_id']) {
                        echo "selected";
                    }
                    ?>
                >

                    <?php
                    echo htmlspecialchars(
                        "Dr. " .
                        $doctor['dr_fn'] . " " .
                        $doctor['dr_ln']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>

    </div>


    <!-- Date -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Date
        </label>

        <input
            type="date"
            name="a_date"
            value="<?php echo htmlspecialchars($appointment['a_date']); ?>"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Time -->

    <div class="mb-6">

        <label class="block font-semibold mb-2">
            Time
        </label>

        <input
            type="time"
            name="a_time"
            value="<?php echo htmlspecialchars($appointment['a_time']); ?>"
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
            Update Appointment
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