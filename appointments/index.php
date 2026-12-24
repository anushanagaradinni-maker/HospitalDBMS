<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";
?>

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold text-blue-700">
        Patient Appointments
    </h1>

    <a href="add.php"
       class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800">
        + Book Appointment
    </a>

</div>

<div class="overflow-x-auto bg-white rounded-lg shadow-md">

<table class="min-w-full">

    <thead class="bg-blue-700 text-white">
        <tr>
            <th class="px-6 py-3 text-left">Appointment ID</th>
            <th class="px-6 py-3 text-left">Date</th>
            <th class="px-6 py-3 text-left">Time</th>
            <th class="px-6 py-3 text-left">Patient</th>
            <th class="px-6 py-3 text-left">Doctor</th>
            <th class="px-6 py-3 text-left">Actions</th>
        </tr>
    </thead>

    <tbody>

<?php

$sql = "SELECT
            a.a_id,
            a.a_date,
            a.a_time,
            CONCAT(p.p_fn, ' ', p.p_ln) AS patient_name,
            CONCAT(d.dr_fn, ' ', d.dr_ln) AS doctor_name
        FROM APPOINTMENT a
        JOIN PATIENT p
            ON a.p_id = p.p_id
        JOIN DOCTOR d
            ON a.dr_id = d.dr_id
        ORDER BY a.a_date, a.a_time";

$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>

        <tr class="border-b hover:bg-gray-50">

            <td class="px-6 py-4">
                <?php echo htmlspecialchars($row['a_id']); ?>
            </td>

            <td class="px-6 py-4">
                <?php echo htmlspecialchars($row['a_date']); ?>
            </td>

            <td class="px-6 py-4">
                <?php echo htmlspecialchars($row['a_time']); ?>
            </td>

            <td class="px-6 py-4 font-semibold">
                <?php echo htmlspecialchars($row['patient_name']); ?>
            </td>

            <td class="px-6 py-4">
                Dr. <?php echo htmlspecialchars($row['doctor_name']); ?>
            </td>

            <td class="px-6 py-4">

                <div class="flex gap-2">

                    <a href="edit.php?id=<?php echo htmlspecialchars($row['a_id']); ?>"
                        class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700">
                            Edit
                    </a>

                    <a href="delete.php?id=<?php echo htmlspecialchars($row['a_id']); ?>"
                        onclick="return confirm('Are you sure you want to delete this appointment?');"
                        class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700">
                            Delete
                    </a>

                </div>

            </td>

        </tr>

<?php
}
?>

    </tbody>

</table>

</div>

<?php
require_once "../includes/footer.php";
?>