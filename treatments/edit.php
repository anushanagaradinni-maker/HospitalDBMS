<?php
require_once "../admin/auth.php";
require_once "../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$t_id = $_GET["id"];


/* Update treatment */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $t_date = $_POST["t_date"];
    $status = $_POST["status"];
    $t_details = $_POST["t_details"];
    $a_id = $_POST["a_id"];
    $dr_id = $_POST["dr_id"];

    $sql = "UPDATE TREATMENT
            SET t_date = ?, status = ?, t_details = ?, a_id = ?, dr_id = ?
            WHERE t_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $t_date,
        $status,
        $t_details,
        $a_id,
        $dr_id,
        $t_id
    ]);

    header("Location: index.php");
    exit;
}


/* Get current treatment */

$sql = "SELECT *
        FROM TREATMENT
        WHERE t_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$t_id]);

$treatment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$treatment) {
    die("Treatment not found.");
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
    Edit Patient Treatment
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
            value="<?php echo htmlspecialchars($treatment['t_id']); ?>"
            disabled
            class="w-full border rounded-lg px-4 py-2 bg-gray-100"
        >

    </div>


    <!-- Treatment Date -->

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Treatment Date
        </label>

        <input
            type="date"
            name="t_date"
            value="<?php echo htmlspecialchars($treatment['t_date']); ?>"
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

            <option value="Ongoing"
                <?php if ($treatment['status'] == 'Ongoing') echo 'selected'; ?>>
                Ongoing
            </option>

            <option value="Completed"
                <?php if ($treatment['status'] == 'Completed') echo 'selected'; ?>>
                Completed
            </option>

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
        ><?php echo htmlspecialchars($treatment['t_details']); ?></textarea>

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

            <?php foreach ($appointments as $appointment) { ?>

                <option
                    value="<?php echo htmlspecialchars($appointment['a_id']); ?>"
                    <?php
                    if ($appointment['a_id'] == $treatment['a_id']) {
                        echo "selected";
                    }
                    ?>
                >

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

            <?php foreach ($doctors as $doctor) { ?>

                <option
                    value="<?php echo htmlspecialchars($doctor['dr_id']); ?>"
                    <?php
                    if ($doctor['dr_id'] == $treatment['dr_id']) {
                        echo "selected";
                    }
                    ?>
                >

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
            Update Treatment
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