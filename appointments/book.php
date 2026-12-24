<?php

require_once "../config/database.php";

$message = "";
$success = false;


/* Get doctors */

$doctors = $pdo->query("
    SELECT
        d.dr_id,
        d.dr_fn,
        d.dr_ln,
        d.specialization,
        dep.dept_name
    FROM DOCTOR d
    JOIN DEPARTMENT dep
        ON d.dep_id = dep.dept_id
    ORDER BY d.dr_fn, d.dr_ln
")->fetchAll(PDO::FETCH_ASSOC);


/* Handle appointment booking */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $p_fn = trim($_POST["p_fn"]);
    $p_ln = trim($_POST["p_ln"]);
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];

    $street = trim($_POST["street"]);
    $city = trim($_POST["city"]);
    $state = trim($_POST["state"]);
    $pincode = trim($_POST["pincode"]);

    $phone = trim($_POST["phone"]);

    $dr_id = $_POST["dr_id"];
    $a_date = $_POST["a_date"];
    $a_time = $_POST["a_time"];


    try {

        $pdo->beginTransaction();


        /* Generate Patient ID */

        $stmt = $pdo->query("
            SELECT MAX(p_id) AS max_id
            FROM PATIENT
        ");

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $p_id = ($row["max_id"] !== null)
            ? $row["max_id"] + 1
            : 301;


        /* Insert Patient */

        $sql = "
            INSERT INTO PATIENT
            (
                p_id,
                p_fn,
                p_ln,
                gender,
                dob,
                street,
                city,
                state,
                pincode
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $p_id,
            $p_fn,
            $p_ln,
            $gender,
            $dob,
            $street,
            $city,
            $state,
            $pincode
        ]);


        /* Insert Phone Number */

        if ($phone !== "") {

            $sql = "
                INSERT INTO P_PHONENO
                (
                    p_id,
                    p_phoneno
                )
                VALUES (?, ?)
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $p_id,
                $phone
            ]);
        }


        /* Generate Appointment ID */

        $stmt = $pdo->query("
            SELECT MAX(a_id) AS max_id
            FROM APPOINTMENT
        ");

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $a_id = ($row["max_id"] !== null)
            ? $row["max_id"] + 1
            : 401;


        /* Insert Appointment */

        $sql = "
            INSERT INTO APPOINTMENT
            (
                a_id,
                a_date,
                a_time,
                p_id,
                dr_id
            )
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $a_id,
            $a_date,
            $a_time,
            $p_id,
            $dr_id
        ]);


        $pdo->commit();

        $message =
            "Appointment booked successfully! " .
            "Your Appointment ID is " . $a_id .
            " and your Patient ID is " . $p_id . ".";

        $success = true;


    } catch (PDOException $e) {

        $pdo->rollBack();

        $message =
            "Unable to book the appointment. " .
            "Please check the entered details and try again.";

        $success = false;
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Book Appointment - Hospital Management System
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100 text-gray-800">


<!-- Navigation -->

<nav class="bg-gradient-to-r from-blue-700 to-cyan-600 text-white shadow-lg">

    <div class="max-w-7xl mx-auto px-6 py-4
                flex justify-between items-center">

        <a href="../index.php"
           class="text-xl font-bold">

            🏥 Hospital Management System

        </a>


        <div class="flex gap-2">

            <a href="../index.php"
               class="px-4 py-2 rounded-lg
                      hover:bg-white/20 transition">

                Home

            </a>


            <a href="../index.php#availability"
                class="px-4 py-2 rounded-lg
                    hover:bg-white/20 transition">

                Doctors

            </a>

        </div>

    </div>

</nav>



<!-- Main Content -->

<main class="max-w-4xl mx-auto px-6 py-10">


    <div class="text-center mb-8">

        <p class="text-sm uppercase tracking-wider
                  text-blue-600 font-semibold">

            Appointment Booking

        </p>


        <h1 class="text-4xl font-bold text-gray-800 mt-2">

            Book an Appointment

        </h1>


        <p class="text-gray-500 mt-3">

            Enter your details and select your preferred doctor.

        </p>

    </div>



    <?php if ($message !== "") { ?>

        <div class="<?php
            echo $success
                ? 'bg-green-50 border-green-200 text-green-700'
                : 'bg-red-50 border-red-200 text-red-700';
        ?>
        border px-5 py-4 rounded-xl mb-6">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>



    <!-- Booking Form -->

    <form method="POST"
          class="bg-white p-8 rounded-2xl shadow-lg">


        <!-- Patient Information -->

        <h2 class="text-2xl font-bold text-blue-700 mb-6">

            Patient Information

        </h2>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


            <!-- First Name -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    First Name

                </label>

                <input
                    type="text"
                    name="p_fn"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3
                           focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter first name">

            </div>



            <!-- Last Name -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Last Name

                </label>

                <input
                    type="text"
                    name="p_ln"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3
                           focus:outline-none
                           focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter last name">

            </div>



            <!-- Gender -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Gender

                </label>

                <select
                    name="gender"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3">

                    <option value="">
                        Select Gender
                    </option>

                    <option value="Male">
                        Male
                    </option>

                    <option value="Female">
                        Female
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

            </div>



            <!-- Date of Birth -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Date of Birth

                </label>

                <input
                    type="date"
                    name="dob"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3">

            </div>



            <!-- Phone -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Phone Number

                </label>

                <input
                    type="tel"
                    name="phone"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3"
                    placeholder="Enter phone number">

            </div>



            <!-- Pincode -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Pincode

                </label>

                <input
                    type="text"
                    name="pincode"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3"
                    placeholder="Enter pincode">

            </div>

        </div>



        <!-- Address -->

        <h2 class="text-2xl font-bold text-blue-700
                   mt-8 mb-6">

            Address

        </h2>


        <div class="space-y-5">


            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Street

                </label>

                <input
                    type="text"
                    name="street"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3"
                    placeholder="Enter street address">

            </div>



            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                <div>

                    <label class="block font-semibold
                                  text-gray-700 mb-2">

                        City

                    </label>

                    <input
                        type="text"
                        name="city"
                        required
                        class="w-full border border-gray-300
                               rounded-lg px-4 py-3"
                        placeholder="Enter city">

                </div>



                <div>

                    <label class="block font-semibold
                                  text-gray-700 mb-2">

                        State

                    </label>

                    <input
                        type="text"
                        name="state"
                        required
                        class="w-full border border-gray-300
                               rounded-lg px-4 py-3"
                        placeholder="Enter state">

                </div>

            </div>

        </div>



        <!-- Appointment Information -->

        <h2 class="text-2xl font-bold text-blue-700
                   mt-8 mb-6">

            Appointment Information

        </h2>


        <div class="space-y-5">


            <!-- Doctor -->

            <div>

                <label class="block font-semibold
                              text-gray-700 mb-2">

                    Select Doctor

                </label>

                <select
                    name="dr_id"
                    required
                    class="w-full border border-gray-300
                           rounded-lg px-4 py-3">

                    <option value="">
                        Select Doctor
                    </option>


                    <?php foreach ($doctors as $doctor) { ?>

                        <option
                            value="<?php echo htmlspecialchars(
                                $doctor["dr_id"]
                            ); ?>">

                            <?php

                            echo htmlspecialchars(
                                "Dr. " .
                                $doctor["dr_fn"] .
                                " " .
                                $doctor["dr_ln"] .
                                " - " .
                                $doctor["specialization"] .
                                " (" .
                                $doctor["dept_name"] .
                                ")"
                            );

                            ?>

                        </option>

                    <?php } ?>

                </select>

            </div>



            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                <!-- Date -->

                <div>

                    <label class="block font-semibold
                                  text-gray-700 mb-2">

                        Appointment Date

                    </label>

                    <input
                        type="date"
                        name="a_date"
                        required
                        min="<?php echo date('Y-m-d'); ?>"
                        class="w-full border border-gray-300
                               rounded-lg px-4 py-3">

                </div>



                <!-- Time -->

                <div>

                    <label class="block font-semibold
                                  text-gray-700 mb-2">

                        Appointment Time

                    </label>

                    <input
                        type="time"
                        name="a_time"
                        required
                        class="w-full border border-gray-300
                               rounded-lg px-4 py-3">

                </div>

            </div>

        </div>



        <!-- Submit -->

        <button
            type="submit"
            class="w-full mt-8 bg-blue-600
                   text-white py-3 rounded-lg
                   hover:bg-blue-700
                   hover:shadow-lg
                   transition font-semibold">

            📅 Book Appointment

        </button>


    </form>

</main>



<!-- Footer -->

<footer class="bg-blue-700 text-white mt-10">

    <div class="max-w-7xl mx-auto px-6 py-6 text-center">

        <p class="font-semibold">

            Hospital Management System

        </p>

        <p class="text-sm mt-1">

            © 2026 Hospital Management System

        </p>

    </div>

</footer>


</body>

</html>