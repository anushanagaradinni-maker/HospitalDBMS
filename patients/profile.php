<?php

require_once "../admin/auth.php";
require_once "../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$p_id = $_GET["id"];

/* Get patient details */
$sql = "SELECT *
        FROM PATIENT
        WHERE p_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient not found.");
}

/* Get phone numbers */
$sql = "SELECT p_phoneno
        FROM P_PHONENO
        WHERE p_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$phones = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";


$sql = "SELECT
            a.a_id,
            a.a_date,
            a.a_time,
            CONCAT(d.dr_fn, ' ', d.dr_ln) AS doctor_name
        FROM APPOINTMENT a
        JOIN DOCTOR d
            ON a.dr_id = d.dr_id
        WHERE a.p_id = ?
        ORDER BY a.a_date, a.a_time";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Get treatments */

$sql = "SELECT
            t.t_id,
            t.t_date,
            t.status,
            t.t_details,
            CONCAT(d.dr_fn, ' ', d.dr_ln) AS doctor_name
        FROM TREATMENT t
        JOIN APPOINTMENT a
            ON t.a_id = a.a_id
        JOIN DOCTOR d
            ON t.dr_id = d.dr_id
        WHERE a.p_id = ?
        ORDER BY t.t_date";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Get medicines */

$sql = "SELECT
            tm.t_id,
            tm.medicine_name,
            tm.quantity,
            tm.duration
        FROM TREATMENT_MEDICINE tm
        JOIN TREATMENT t
            ON tm.t_id = t.t_id
        JOIN APPOINTMENT a
            ON t.a_id = a.a_id
        WHERE a.p_id = ?
        ORDER BY tm.t_id";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Get bills */

$sql = "SELECT
            b.b_id,
            b.b_date,
            b.paymethod,
            b.paystatus,
            b.totalamount,
            b.t_id
        FROM BILL b
        JOIN TREATMENT t
            ON b.t_id = t.t_id
        JOIN APPOINTMENT a
            ON t.a_id = a.a_id
        WHERE a.p_id = ?
        ORDER BY b.b_date";

$stmt = $pdo->prepare($sql);
$stmt->execute([$p_id]);

$bills = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<h1 class="text-3xl font-bold text-blue-700 mb-6">
    Patient Profile
</h1>

<div class="bg-white p-6 rounded-lg shadow-md">

    <h2 class="text-2xl font-bold mb-4">
        <?php echo htmlspecialchars($patient["p_fn"] . " " . $patient["p_ln"]); ?>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <p>
            <strong>Patient ID:</strong>
            <?php echo $patient["p_id"]; ?>
        </p>

        <p>
            <strong>Gender:</strong>
            <?php echo htmlspecialchars($patient["gender"]); ?>
        </p>

        <p>
            <strong>Date of Birth:</strong>
            <?php echo $patient["dob"]; ?>
        </p>

        <p>
            <strong>City:</strong>
            <?php echo htmlspecialchars($patient["city"]); ?>
        </p>

        <p>
            <strong>State:</strong>
            <?php echo htmlspecialchars($patient["state"]); ?>
        </p>

        <p>
            <strong>Pincode:</strong>
            <?php echo htmlspecialchars($patient["pincode"]); ?>
        </p>

        <p class="md:col-span-2">
            <strong>Street:</strong>
            <?php echo htmlspecialchars($patient["street"]); ?>
        </p>

    </div>

</div>

<!-- Phone Numbers -->

<div class="bg-white p-6 rounded-lg shadow-md mt-6">

    <h2 class="text-xl font-bold text-blue-700 mb-4">
        Phone Numbers
    </h2>

    <?php if (count($phones) > 0): ?>

        <ul class="space-y-2">

            <?php foreach ($phones as $phone): ?>

                <li class="border p-3 rounded">
                    <?php echo htmlspecialchars($phone["p_phoneno"]); ?>
                </li>

            <?php endforeach; ?>

        </ul>

    <?php else: ?>

        <p class="text-gray-500">
            No phone numbers added.
        </p>

    <?php endif; ?>

</div>

<!-- Appointments -->

<div class="bg-white p-6 rounded-lg shadow-md mt-6">

    <h2 class="text-xl font-bold text-blue-700 mb-4">
        Appointments
    </h2>

    <?php if (count($appointments) > 0): ?>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>
                    <tr class="bg-blue-100">
                        <th class="border p-3 text-left">Appointment ID</th>
                        <th class="border p-3 text-left">Date</th>
                        <th class="border p-3 text-left">Time</th>
                        <th class="border p-3 text-left">Doctor</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($appointments as $appointment): ?>

                        <tr>
                            <td class="border p-3">
                                <?php echo htmlspecialchars($appointment["a_id"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($appointment["a_date"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($appointment["a_time"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($appointment["doctor_name"]); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p class="text-gray-500">
            No appointments found.
        </p>

    <?php endif; ?>

</div>

<!-- Treatments -->

<div class="bg-white p-6 rounded-lg shadow-md mt-6">

    <h2 class="text-xl font-bold text-blue-700 mb-4">
        Treatments
    </h2>

    <?php if (count($treatments) > 0): ?>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>
                    <tr class="bg-blue-100">
                        <th class="border p-3 text-left">Treatment ID</th>
                        <th class="border p-3 text-left">Date</th>
                        <th class="border p-3 text-left">Status</th>
                        <th class="border p-3 text-left">Details</th>
                        <th class="border p-3 text-left">Doctor</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($treatments as $treatment): ?>

                        <tr>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($treatment["t_id"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($treatment["t_date"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($treatment["status"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($treatment["t_details"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($treatment["doctor_name"]); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p class="text-gray-500">
            No treatments found.
        </p>

    <?php endif; ?>

</div>

<!-- Medicines -->

<div class="bg-white p-6 rounded-lg shadow-md mt-6">

    <h2 class="text-xl font-bold text-blue-700 mb-4">
        Medicines
    </h2>

    <?php if (count($medicines) > 0): ?>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>
                    <tr class="bg-blue-100">
                        <th class="border p-3 text-left">Treatment ID</th>
                        <th class="border p-3 text-left">Medicine Name</th>
                        <th class="border p-3 text-left">Quantity</th>
                        <th class="border p-3 text-left">Duration</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($medicines as $medicine): ?>

                        <tr>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($medicine["t_id"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($medicine["medicine_name"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($medicine["quantity"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($medicine["duration"]); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p class="text-gray-500">
            No medicines found.
        </p>

    <?php endif; ?>

</div>

<!-- Bills -->

<div class="bg-white p-6 rounded-lg shadow-md mt-6">

    <h2 class="text-xl font-bold text-blue-700 mb-4">
        Bills
    </h2>

    <?php if (count($bills) > 0): ?>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>
                    <tr class="bg-blue-100">
                        <th class="border p-3 text-left">Bill ID</th>
                        <th class="border p-3 text-left">Date</th>
                        <th class="border p-3 text-left">Payment Method</th>
                        <th class="border p-3 text-left">Payment Status</th>
                        <th class="border p-3 text-left">Total Amount</th>
                        <th class="border p-3 text-left">Treatment ID</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($bills as $bill): ?>

                        <tr>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($bill["b_id"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($bill["b_date"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($bill["paymethod"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($bill["paystatus"]); ?>
                            </td>

                            <td class="border p-3">
                                ₹<?php echo htmlspecialchars($bill["totalamount"]); ?>
                            </td>

                            <td class="border p-3">
                                <?php echo htmlspecialchars($bill["t_id"]); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p class="text-gray-500">
            No bills found.
        </p>

    <?php endif; ?>

</div>

<a href="index.php"
   class="inline-block mt-6 bg-gray-600 text-white px-5 py-3 rounded-lg hover:bg-gray-700">
    ← Back to Patients
</a>

<?php require_once "../includes/footer.php"; ?>