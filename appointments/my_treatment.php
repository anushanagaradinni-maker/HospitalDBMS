<?php

require_once "../config/database.php";
require_once "../includes/header.php";

$message = "";
$appointment = null;
$treatments = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $a_id = trim($_POST["a_id"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($a_id === "" || $phone === "") {

        $message = "Please enter your Appointment ID and phone number.";

    } else {

        /*
         * Find the appointment using:
         * Appointment ID + patient's registered phone number
         */
        $sql = "
            SELECT
                a.a_id,
                a.a_date,
                a.a_time,
                p.p_id,
                CONCAT(p.p_fn, ' ', p.p_ln) AS patient_name,
                CONCAT(d.dr_fn, ' ', d.dr_ln) AS doctor_name
            FROM APPOINTMENT a
            JOIN PATIENT p
                ON a.p_id = p.p_id
            JOIN P_PHONENO ph
                ON p.p_id = ph.p_id
            JOIN DOCTOR d
                ON a.dr_id = d.dr_id
            WHERE a.a_id = ?
              AND ph.p_phoneno = ?
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $a_id,
            $phone
        ]);

        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$appointment) {

            $message = "Appointment ID or phone number is incorrect.";

        } else {

            /*
             * Get all treatments for this appointment
             */
            $sql = "
                SELECT
                    t.t_id,
                    t.t_date,
                    t.status,
                    t.t_details
                FROM TREATMENT t
                WHERE t.a_id = ?
                ORDER BY t.t_date DESC
            ";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $appointment["a_id"]
            ]);

            $treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);


            /*
             * Get medicines for each treatment
             */
            foreach ($treatments as &$treatment) {

                $sql = "
                    SELECT
                        medicine_name,
                        quantity,
                        duration
                    FROM TREATMENT_MEDICINE
                    WHERE t_id = ?
                    ORDER BY medicine_name
                ";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $treatment["t_id"]
                ]);

                $treatment["medicines"] =
                    $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            unset($treatment);
        }
    }
}

?>


<div class="max-w-5xl mx-auto">

    <!-- Page Header -->
    <div class="text-center mb-8">

        <p class="text-blue-600 font-semibold uppercase tracking-widest text-sm">
            Patient Portal
        </p>

        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2">
            My Treatment & Medicines
        </h1>

        <p class="text-gray-500 mt-3">
            Check your treatment details and prescribed medicines.
        </p>

    </div>


    <!-- Verification Form -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100
                p-6 md:p-8 max-w-2xl mx-auto mb-8">

        <h2 class="text-xl font-bold text-gray-800 mb-2">
            Check Your Treatment
        </h2>

        <p class="text-gray-500 mb-6">
            Enter the Appointment ID and phone number used during booking.
        </p>


        <?php if ($message !== "") { ?>

            <div class="bg-red-50 border border-red-200 text-red-700
                        px-4 py-3 rounded-lg mb-6">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <form method="POST">

            <!-- Appointment ID -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Appointment ID
                </label>

                <input
                    type="number"
                    name="a_id"
                    required
                    value="<?php echo htmlspecialchars($_POST["a_id"] ?? ""); ?>"
                    placeholder="Example: 401"
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- Phone -->
            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">
                    Registered Phone Number
                </label>

                <input
                    type="text"
                    name="phone"
                    required
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                    placeholder="Enter your registered phone number"
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-3 focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg
                       font-semibold hover:bg-blue-700 transition">

                View My Treatment

            </button>

        </form>

    </div>


    <?php if ($appointment) { ?>

        <!-- Appointment Information -->
        <div class="bg-white rounded-2xl shadow-md border border-gray-100
                    p-6 mb-8">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Appointment Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-gray-500 text-sm">
                        Patient
                    </p>

                    <p class="font-semibold text-gray-800">
                        <?php echo htmlspecialchars($appointment["patient_name"]); ?>
                    </p>
                </div>


                <div>
                    <p class="text-gray-500 text-sm">
                        Appointment ID
                    </p>

                    <p class="font-semibold text-gray-800">
                        <?php echo htmlspecialchars($appointment["a_id"]); ?>
                    </p>
                </div>


                <div>
                    <p class="text-gray-500 text-sm">
                        Date
                    </p>

                    <p class="font-semibold text-gray-800">
                        <?php echo htmlspecialchars($appointment["a_date"]); ?>
                    </p>
                </div>


                <div>
                    <p class="text-gray-500 text-sm">
                        Time
                    </p>

                    <p class="font-semibold text-gray-800">
                        <?php echo htmlspecialchars($appointment["a_time"]); ?>
                    </p>
                </div>


                <div>
                    <p class="text-gray-500 text-sm">
                        Doctor
                    </p>

                    <p class="font-semibold text-gray-800">
                        Dr.
                        <?php echo htmlspecialchars($appointment["doctor_name"]); ?>
                    </p>
                </div>

            </div>

        </div>


        <?php if (count($treatments) > 0) { ?>

            <!-- Treatments -->
            <?php foreach ($treatments as $treatment) { ?>

                <div class="bg-white rounded-2xl shadow-md
                            border border-gray-100 p-6 mb-6">

                    <div class="flex flex-col md:flex-row
                                md:items-center md:justify-between
                                gap-3 mb-5">

                        <div>

                            <h2 class="text-xl font-bold text-gray-800">
                                Treatment #<?php echo htmlspecialchars($treatment["t_id"]); ?>
                            </h2>

                            <p class="text-gray-500 mt-1">
                                Date:
                                <?php echo htmlspecialchars($treatment["t_date"]); ?>
                            </p>

                        </div>


                        <span class="inline-block bg-blue-100 text-blue-700
                                     px-4 py-2 rounded-full font-semibold">

                            <?php echo htmlspecialchars($treatment["status"]); ?>

                        </span>

                    </div>


                    <!-- Treatment Details -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">

                        <p class="text-gray-500 text-sm mb-1">
                            Treatment Details
                        </p>

                        <p class="text-gray-700">
                            <?php
                            echo htmlspecialchars(
                                $treatment["t_details"]
                            );
                            ?>
                        </p>

                    </div>


                    <!-- Medicines -->
                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        💊 Prescribed Medicines
                    </h3>


                    <?php if (count($treatment["medicines"]) > 0) { ?>

                        <div class="overflow-x-auto">

                            <table class="w-full">

                                <thead class="bg-blue-700 text-white">

                                    <tr>

                                        <th class="px-4 py-3 text-left">
                                            Medicine
                                        </th>

                                        <th class="px-4 py-3 text-left">
                                            Quantity
                                        </th>

                                        <th class="px-4 py-3 text-left">
                                            Duration
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php foreach (
                                        $treatment["medicines"]
                                        as $medicine
                                    ) { ?>

                                        <tr class="border-b">

                                            <td class="px-4 py-3 font-semibold
                                                       text-gray-800">

                                                <?php
                                                echo htmlspecialchars(
                                                    $medicine["medicine_name"]
                                                );
                                                ?>

                                            </td>


                                            <td class="px-4 py-3 text-gray-600">

                                                <?php
                                                echo htmlspecialchars(
                                                    $medicine["quantity"]
                                                );
                                                ?>

                                            </td>


                                            <td class="px-4 py-3 text-gray-600">

                                                <?php
                                                echo htmlspecialchars(
                                                    $medicine["duration"]
                                                );
                                                ?>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    <?php } else { ?>

                        <div class="bg-yellow-50 border border-yellow-200
                                    text-yellow-700 px-4 py-3 rounded-lg">

                            No medicines have been added for this treatment yet.

                        </div>

                    <?php } ?>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="bg-yellow-50 border border-yellow-200
                        text-yellow-700 px-5 py-4 rounded-xl">

                <p class="font-semibold">
                    Treatment has not been generated yet.
                </p>

                <p class="text-sm mt-1">
                    Please check again after your doctor creates the treatment.

                </p>

            </div>

        <?php } ?>

    <?php } ?>

</div>


<?php
require_once "../includes/footer.php";
?>