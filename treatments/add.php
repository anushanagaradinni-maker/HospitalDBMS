<?php
require_once "../admin/auth.php";
require_once "../config/database.php";


/* Add treatment */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $t_date = $_POST["t_date"];
    $status = $_POST["status"];
    $t_details = $_POST["t_details"];
    $a_id = $_POST["a_id"];
    $dr_id = $_POST["dr_id"];


    /* Generate Treatment ID */

    $maxId = $pdo->query(
        "SELECT MAX(t_id) FROM TREATMENT"
    )->fetchColumn();

    $t_id = $maxId ? $maxId + 1 : 501;


    /* Insert treatment */

    $sql = "INSERT INTO TREATMENT
            (t_id, t_date, status, t_details, a_id, dr_id)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $t_id,
        $t_date,
        $status,
        $t_details,
        $a_id,
        $dr_id
    ]);


    header("Location: index.php");
    exit;
}


/* Get appointments */

$appointments = $pdo->query(
    "SELECT
        a.a_id,
        a.a_date,
        a.a_time,
        CONCAT(p.p_fn, ' ', p.p_ln) AS patient_name
     FROM APPOINTMENT a
     JOIN PATIENT p
        ON a.p_id = p.p_id
     ORDER BY a.a_date, a.a_time"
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
    Add Patient Treatment
</h1>

<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">

<form method="POST">


    <!-- Treatment Date -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Treatment Date
        </label>

        <input
            type="date"
            name="t_date"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

    </div>


    <!-- Status -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Status
        </label>

        <select
            name="status"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">Select Status</option>
            <option value="Ongoing">Ongoing</option>
            <option value="Completed">Completed</option>

        </select>

    </div>


    <!-- Treatment Details -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Treatment Details
        </label>

        <textarea
            name="t_details"
            rows="4"
            required
            class="w-full border rounded-lg px-4 py-2"
            placeholder="Enter treatment details"
        ></textarea>

    </div>


    <!-- Appointment -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Appointment
        </label>

        <select
            name="a_id"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">Select Appointment</option>

            <?php foreach ($appointments as $appointment) { ?>

                <option value="<?php echo htmlspecialchars($appointment['a_id']); ?>">

                    <?php
                    echo htmlspecialchars(
                        $appointment['a_id'] .
                        " - " .
                        $appointment['patient_name'] .
                        " - " .
                        $appointment['a_date'] .
                        " " .
                        $appointment['a_time']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>

    </div>


    <!-- Doctor -->

    <div class="mb-6">

        <label class="block font-semibold mb-2">
            Doctor
        </label>

        <select
            name="dr_id"
            required
            class="w-full border rounded-lg px-4 py-2"
        >

            <option value="">Select Doctor</option>

            <?php foreach ($doctors as $doctor) { ?>

                <option value="<?php echo htmlspecialchars($doctor['dr_id']); ?>">

                    <?php
                    echo htmlspecialchars(
                        "Dr. " .
                        $doctor['dr_fn'] .
                        " " .
                        $doctor['dr_ln']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>

    </div>


    <!-- Buttons -->

    <div class="flex gap-3">

        <button
            type="submit"
            class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800"
        >
            Add Treatment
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