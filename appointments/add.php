<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $p_id = $_POST["p_id"];
    $dr_id = $_POST["dr_id"];
    $a_date = $_POST["a_date"];
    $a_time = $_POST["a_time"];

    // Generate a new Appointment ID
    $maxId = $pdo->query(
        "SELECT MAX(a_id) FROM APPOINTMENT"
    )->fetchColumn();

    $a_id = $maxId ? $maxId + 1 : 401;

    // Insert appointment
    $sql = "INSERT INTO APPOINTMENT
            (a_id, a_date, a_time, p_id, dr_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $a_id,
        $a_date,
        $a_time,
        $p_id,
        $dr_id
    ]);

    header("Location: index.php");
    exit;
}

require_once "../includes/header.php";
?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Book New Appointment
</h1>

<div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">

    <form method="POST">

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
                <option value="">Select Patient</option>

                <?php
                $patients = $pdo->query(
                    "SELECT p_id, p_fn, p_ln
                     FROM PATIENT
                     ORDER BY p_fn, p_ln"
                );

                while ($patient = $patients->fetch(PDO::FETCH_ASSOC)) {
                ?>

                    <option value="<?php echo htmlspecialchars($patient['p_id']); ?>">
                        <?php
                        echo htmlspecialchars(
                            $patient['p_fn'] . ' ' . $patient['p_ln']
                        );
                        ?>
                    </option>

                <?php
                }
                ?>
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
                <option value="">Select Doctor</option>

                <?php
                $doctors = $pdo->query(
                    "SELECT dr_id, dr_fn, dr_ln, specialization
                     FROM DOCTOR
                     ORDER BY dr_fn, dr_ln"
                );

                while ($doctor = $doctors->fetch(PDO::FETCH_ASSOC)) {
                ?>

                    <option value="<?php echo htmlspecialchars($doctor['dr_id']); ?>">
                        <?php
                        echo htmlspecialchars(
                            "Dr. " . $doctor['dr_fn'] . " " .
                            $doctor['dr_ln'] . " - " .
                            $doctor['specialization']
                        );
                        ?>
                    </option>

                <?php
                }
                ?>
            </select>
        </div>


        <!-- Date -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Appointment Date
            </label>

            <input
                type="date"
                name="a_date"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>


        <!-- Time -->
        <div class="mb-6">
            <label class="block font-semibold mb-2">
                Appointment Time
            </label>

            <input
                type="time"
                name="a_time"
                required
                class="w-full border rounded-lg px-4 py-2"
            >
        </div>


        <button
            type="submit"
            class="bg-blue-700 text-white px-6 py-3 rounded-lg hover:bg-blue-800"
        >
            Book Appointment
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