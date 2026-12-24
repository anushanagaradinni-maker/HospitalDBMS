<?php

require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$sql = "SELECT * FROM PatientAppointments ORDER BY a_date, a_time";
$stmt = $pdo->query($sql);

?>

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <div>
            <p class="text-sm uppercase tracking-wider text-blue-600 font-semibold">
                Database View
            </p>

            <h1 class="text-3xl font-bold text-gray-800 mt-1">
                Patient Appointments
            </h1>

            <p class="text-gray-500 mt-1">
                Appointment details retrieved from the PatientAppointments database view.
            </p>
        </div>

    </div>


    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

        <div class="overflow-x-auto">

            <table class="min-w-full">

                <thead class="bg-blue-700 text-white">

                    <tr>

                        <th class="px-6 py-3 text-left">
                            Appointment ID
                        </th>

                        <th class="px-6 py-3 text-left">
                            Date
                        </th>

                        <th class="px-6 py-3 text-left">
                            Time
                        </th>

                        <th class="px-6 py-3 text-left">
                            Patient
                        </th>

                        <th class="px-6 py-3 text-left">
                            Doctor
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

                        <tr class="border-b hover:bg-gray-50">

                            <td class="px-6 py-4">
                                <?php echo htmlspecialchars($row["a_id"]); ?>
                            </td>

                            <td class="px-6 py-4">
                                <?php echo htmlspecialchars($row["a_date"]); ?>
                            </td>

                            <td class="px-6 py-4">
                                <?php echo htmlspecialchars($row["a_time"]); ?>
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                <?php echo htmlspecialchars($row["patient_name"]); ?>
                            </td>

                            <td class="px-6 py-4">
                                Dr.
                                <?php echo htmlspecialchars($row["doctor_name"]); ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
require_once "../includes/footer.php";
?>